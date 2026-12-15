<?php

namespace Tests\Feature;

use App\Models\GameSave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CloudSaveTest extends TestCase
{
    use RefreshDatabase;

    private function loginUser(): array
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);

        $res = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        return [
            'user' => $user,
            'token' => $res->json('data.token'),
            'secret' => $res->json('data.session_secret'),
        ];
    }

    private function signedPost(string $path, array $payload, string $token, string $secret)
    {
        $rawBody = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $timestamp = (string) time();
        $idempotencyKey = (string) Str::uuid();
        $signingString = implode("\n", [
            'POST',
            $path,
            $timestamp,
            $idempotencyKey,
            hash('sha256', $rawBody),
        ]);
        $signature = hash_hmac('sha256', $signingString, $secret);

        return $this->call('POST', $path, [], [], [], [
            'HTTP_AUTHORIZATION' => "Bearer {$token}",
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TIMESTAMP' => $timestamp,
            'HTTP_IDEMPOTENCY_KEY' => $idempotencyKey,
            'HTTP_X_SIGNATURE' => $signature,
        ], $rawBody);
    }

    private function samplePayload(int $baseVersion = 0, int $turn = 1, bool $forceOverwrite = false): array
    {
        return [
            'base_version' => $baseVersion,
            'force_overwrite' => $forceOverwrite,
            'milestone' => null,
            'game_data' => [
                'turn_number' => $turn,
                'phase' => 'DAY_KINGDOM',
                'resources' => [
                    'wood' => 100,
                    'stone' => 50,
                    'food' => 120,
                    'silver_sigil' => 1,
                ],
                'buildings' => [
                    ['slot' => 1, 'type' => 'Farm', 'level' => 1],
                ],
                'unlocked_sigils' => ['sigil_ember'],
            ],
        ];
    }

    public function test_can_create_and_load_cloud_save_with_etag(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $createResponse = $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $auth['token'], $auth['secret']);
        $createResponse->assertOk()
            ->assertJsonPath('data.version', 1)
            ->assertJsonPath('data.turn_number', 1);

        $checksum = $createResponse->json('data.checksum');

        $loadResponse = $this->withHeader('Authorization', "Bearer {$auth['token']}")
            ->getJson('/api/saves/auto_save');
        $loadResponse->assertOk()
            ->assertHeader('ETag', $checksum)
            ->assertJsonPath('data.game_data.resources.wood', 100);

        $notModified = $this->withHeaders([
            'Authorization' => "Bearer {$auth['token']}",
            'If-None-Match' => $checksum,
        ])->getJson('/api/saves/auto_save');
        $notModified->assertStatus(304);
    }

    public function test_optimistic_locking_returns_409_on_stale_version_and_cleans_up_storage(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $auth['token'], $auth['secret'])->assertOk();
        $this->signedPost('/api/saves/auto_save', $this->samplePayload(1, 2), $auth['token'], $auth['secret'])->assertOk()
            ->assertJsonPath('data.version', 2);

        $filesBeforeConflict = count(Storage::disk('local')->allFiles());

        $conflictResponse = $this->signedPost('/api/saves/auto_save', $this->samplePayload(1, 3), $auth['token'], $auth['secret']);
        $conflictResponse->assertStatus(409)
            ->assertJsonPath('error.code', 'VERSION_CONFLICT')
            ->assertJsonPath('error.details.server_version', 2)
            ->assertJsonPath('error.details.client_base_version', 1);

        $this->assertCount($filesBeforeConflict, Storage::disk('local')->allFiles());
    }

    public function test_force_overwrite_succeeds_creates_auto_snapshot_and_logs_audit(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $auth['token'], $auth['secret'])->assertOk();
        $this->signedPost('/api/saves/auto_save', $this->samplePayload(1, 2), $auth['token'], $auth['secret'])->assertOk();

        // Clear snapshots to ensure force_overwrite creates an auto-snapshot of v2
        \App\Models\SaveSnapshot::query()->delete();

        $response = $this->signedPost('/api/saves/auto_save', $this->samplePayload(1, 3, true), $auth['token'], $auth['secret']);
        $response->assertOk()
            ->assertJsonPath('data.version', 3)
            ->assertJsonPath('data.turn_number', 3);

        $this->assertDatabaseHas('save_snapshots', [
            'version' => 2,
            'note' => 'Auto: before force_overwrite',
        ]);

        $this->assertDatabaseHas('tamper_logs', [
            'user_id' => $auth['user']->id,
            'slot_name' => 'auto_save',
            'reason' => 'Force Overwrite',
            'severity' => 'low',
        ]);
    }

    public function test_payload_over_256kb_returns_413(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $hugeBody = str_repeat('a', 260 * 1024);
        $timestamp = (string) time();
        $key = (string) Str::uuid();
        $sig = hash_hmac('sha256', implode("\n", ['POST', '/api/saves/auto_save', $timestamp, $key, hash('sha256', $hugeBody)]), $auth['secret']);

        $res = $this->call('POST', '/api/saves/auto_save', [], [], [], [
            'HTTP_AUTHORIZATION' => "Bearer {$auth['token']}",
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TIMESTAMP' => $timestamp,
            'HTTP_IDEMPOTENCY_KEY' => $key,
            'HTTP_X_SIGNATURE' => $sig,
        ], $hugeBody);

        $res->assertStatus(413)
            ->assertJsonPath('error.code', 'PAYLOAD_TOO_LARGE');
    }

    public function test_rate_limit_returns_429_with_retry_after_on_11th_request(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        for ($i = 1; $i <= 10; $i++) {
            $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $auth['token'], $auth['secret']);
        }

        $eleventh = $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $auth['token'], $auth['secret']);
        $eleventh->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonPath('error.code', 'RATE_LIMITED');
    }

    public function test_user_cannot_access_another_users_save(): void
    {
        Storage::fake('local');
        $userA = $this->loginUser();
        $userB = $this->loginUser();

        $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $userA['token'], $userA['secret'])->assertOk();

        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', "Bearer {$userB['token']}")
            ->getJson('/api/saves/auto_save')
            ->assertStatus(404)
            ->assertJsonPath('error.code', 'SAVE_NOT_FOUND');
    }

    public function test_get_detects_corrupted_checksum_and_returns_500_save_corrupted(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $this->signedPost('/api/saves/auto_save', $this->samplePayload(0, 1), $auth['token'], $auth['secret'])->assertOk();

        $save = GameSave::where('user_id', $auth['user']->id)->firstOrFail();
        Storage::disk('local')->put($save->r2_path, gzencode('{"tampered":true}'));

        $this->withHeader('Authorization', "Bearer {$auth['token']}")
            ->getJson('/api/saves/auto_save')
            ->assertStatus(500)
            ->assertJsonPath('error.code', 'SAVE_CORRUPTED');
    }
}
