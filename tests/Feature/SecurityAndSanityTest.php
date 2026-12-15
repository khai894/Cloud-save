<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityAndSanityTest extends TestCase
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

    private function sign(string $path, string $rawBody, string $secret, ?string $timestamp = null, ?string $key = null): array
    {
        $timestamp ??= (string) time();
        $key ??= (string) Str::uuid();
        $signingString = implode("\n", ['POST', $path, $timestamp, $key, hash('sha256', $rawBody)]);

        return [
            'timestamp' => $timestamp,
            'key' => $key,
            'signature' => hash_hmac('sha256', $signingString, $secret),
        ];
    }

    private function sendSigned(string $path, array $payload, string $token, string $secret, ?string $timestamp = null, ?string $key = null, ?string $overrideSig = null)
    {
        $rawBody = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $sig = $this->sign($path, $rawBody, $secret, $timestamp, $key);

        return $this->call('POST', $path, [], [], [], [
            'HTTP_AUTHORIZATION' => "Bearer {$token}",
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TIMESTAMP' => $sig['timestamp'],
            'HTTP_IDEMPOTENCY_KEY' => $sig['key'],
            'HTTP_X_SIGNATURE' => $overrideSig ?? $sig['signature'],
        ], $rawBody);
    }

    private function samplePayload(int $baseVersion = 0, int $turn = 1, int $wood = 100): array
    {
        return [
            'base_version' => $baseVersion,
            'game_data' => [
                'turn_number' => $turn,
                'phase' => 'DAY_KINGDOM',
                'resources' => ['wood' => $wood, 'stone' => 50, 'food' => 120, 'silver_sigil' => 1],
                'buildings' => [['slot' => 1, 'type' => 'Farm', 'level' => 1]],
                'unlocked_sigils' => ['sigil_ember'],
            ],
        ];
    }

    public function test_invalid_hmac_signature_is_blocked_and_logged(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $res = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'], overrideSig: str_repeat('a', 64));
        $res->assertStatus(403)->assertJsonPath('error.code', 'INVALID_SIGNATURE');

        $this->assertDatabaseHas('tamper_logs', [
            'user_id' => $auth['user']->id,
            'rule_code' => 'INVALID_SIGNATURE',
        ]);
    }

    public function test_stale_timestamp_triggers_replay_detected(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $oldTimestamp = (string) (time() - 120);
        $res = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'], timestamp: $oldTimestamp);
        $res->assertStatus(403)->assertJsonPath('error.code', 'REPLAY_DETECTED');
    }

    public function test_idempotency_returns_cached_response_and_rejects_reused_key_with_different_body(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();
        $key = (string) Str::uuid();
        $payload = $this->samplePayload(0, 1);

        $first = $this->sendSigned('/api/saves/auto_save', $payload, $auth['token'], $auth['secret'], key: $key);
        $first->assertOk()->assertJsonPath('data.version', 1);

        $replay = $this->sendSigned('/api/saves/auto_save', $payload, $auth['token'], $auth['secret'], key: $key);
        $replay->assertOk()
            ->assertHeader('Idempotent-Replay', 'true')
            ->assertJsonPath('data.version', 1);

        $reused = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(0, 2), $auth['token'], $auth['secret'], key: $key);
        $reused->assertStatus(422)->assertJsonPath('error.code', 'IDEMPOTENCY_KEY_REUSED');
    }

    public function test_sanity_validator_blocks_turn_regression_and_resource_spike(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(0, 5, 100), $auth['token'], $auth['secret'])->assertOk();

        // Turn regression
        $regression = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 3, 100), $auth['token'], $auth['secret']);
        $regression->assertStatus(403)
            ->assertJsonPath('error.code', 'SANITY_VIOLATION')
            ->assertJsonPath('error.details.rule', 'TURN_REGRESSION');

        // Resource spike (wood jumps from 100 to 99999 in 1 turn)
        $spike = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 6, 99999), $auth['token'], $auth['secret']);
        $spike->assertStatus(403)
            ->assertJsonPath('error.code', 'SANITY_VIOLATION')
            ->assertJsonPath('error.details.rule', 'RESOURCE_SPIKE');
    }
}
