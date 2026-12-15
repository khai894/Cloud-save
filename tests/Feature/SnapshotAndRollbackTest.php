<?php

namespace Tests\Feature;

use App\Jobs\CreateSnapshotJob;
use App\Models\SaveSnapshot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SnapshotAndRollbackTest extends TestCase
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
        $key = (string) Str::uuid();
        $signingString = implode("\n", ['POST', $path, $timestamp, $key, hash('sha256', $rawBody)]);

        return $this->call('POST', $path, [], [], [], [
            'HTTP_AUTHORIZATION' => "Bearer {$token}",
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TIMESTAMP' => $timestamp,
            'HTTP_IDEMPOTENCY_KEY' => $key,
            'HTTP_X_SIGNATURE' => hash_hmac('sha256', $signingString, $secret),
        ], $rawBody);
    }

    public function test_save_dispatches_snapshot_job_and_rollback_creates_new_version(): void
    {
        Storage::fake('local');
        Queue::fake();
        $auth = $this->loginUser();

        $v1Payload = [
            'base_version' => 0,
            'milestone' => 'before_boss',
            'game_data' => [
                'turn_number' => 1,
                'phase' => 'DAY_KINGDOM',
                'resources' => ['wood' => 100, 'stone' => 50, 'food' => 120, 'silver_sigil' => 1],
                'buildings' => [['slot' => 1, 'type' => 'Farm', 'level' => 1]],
                'unlocked_sigils' => ['sigil_ember'],
            ],
        ];

        $this->signedPost('/api/saves/auto_save', $v1Payload, $auth['token'], $auth['secret'])->assertOk();
        Queue::assertPushed(CreateSnapshotJob::class);

        // Execute snapshot job synchronously for v1
        $save = $auth['user']->hasMany(\App\Models\GameSave::class)->first();
        (new CreateSnapshotJob($save->id, 1, 1, $save->r2_path, $save->checksum, 'Milestone: before_boss', true))->handle();

        $snapshot = SaveSnapshot::where('game_save_id', $save->id)->firstOrFail();

        // Save v2
        $v2Payload = $v1Payload;
        $v2Payload['base_version'] = 1;
        $v2Payload['milestone'] = null;
        $v2Payload['game_data']['turn_number'] = 2;
        $v2Payload['game_data']['resources']['wood'] = 110;

        $this->signedPost('/api/saves/auto_save', $v2Payload, $auth['token'], $auth['secret'])->assertOk()
            ->assertJsonPath('data.version', 2);

        // Rollback to v1 -> creates v3 with v1 data
        $rollbackRes = $this->signedPost(
            "/api/saves/auto_save/rollback/{$snapshot->id}",
            ['base_version' => 2],
            $auth['token'],
            $auth['secret']
        );

        $rollbackRes->assertOk()
            ->assertJsonPath('data.version', 3)
            ->assertJsonPath('data.turn_number', 1);
    }
}
