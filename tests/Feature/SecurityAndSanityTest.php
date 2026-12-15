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

    private function sendSigned(string $path, array $payload, string $token, string $secret, ?string $timestamp = null, ?string $key = null, ?string $overrideSig = null, ?string $rawBodyOverride = null)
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
        ], $rawBodyOverride ?? $rawBody);
    }

    private function samplePayload(
        int $baseVersion = 0,
        int $turn = 1,
        int $wood = 100,
        int $silverSigil = 1,
        array $buildings = [['slot' => 1, 'type' => 'Farm', 'level' => 1]],
        array $sigils = ['sigil_ember'],
    ): array {
        return [
            'base_version' => $baseVersion,
            'game_data' => [
                'turn_number' => $turn,
                'phase' => 'DAY_KINGDOM',
                'resources' => ['wood' => $wood, 'stone' => 50, 'food' => 120, 'silver_sigil' => $silverSigil],
                'buildings' => $buildings,
                'unlocked_sigils' => $sigils,
            ],
        ];
    }

    public function test_missing_headers_returns_400(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $this->withHeader('Authorization', "Bearer {$auth['token']}")
            ->postJson('/api/saves/auto_save', $this->samplePayload())
            ->assertStatus(400)
            ->assertJsonPath('error.code', 'MISSING_HEADER');
    }

    public function test_invalid_hmac_and_one_byte_tamper_and_cross_endpoint_sig_are_blocked(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        // 1. Wrong signature
        $res = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'], overrideSig: str_repeat('a', 64));
        $res->assertStatus(403)->assertJsonPath('error.code', 'INVALID_SIGNATURE');
        $this->assertDatabaseHas('tamper_logs', [
            'user_id' => $auth['user']->id,
            'rule_code' => 'INVALID_SIGNATURE',
        ]);

        // 2. Modify 1 byte of body after signing
        $payload = $this->samplePayload(0, 1, 100);
        $tamperedRaw = str_replace('"wood":100', '"wood":101', json_encode($payload, JSON_UNESCAPED_UNICODE));
        $this->sendSigned('/api/saves/auto_save', $payload, $auth['token'], $auth['secret'], rawBodyOverride: $tamperedRaw)
            ->assertStatus(403)
            ->assertJsonPath('error.code', 'INVALID_SIGNATURE');

        // 3. Signature signed for /api/saves/auto_save sent to /api/saves/slot_1
        $rawBody = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $sigForAutoSave = $this->sign('/api/saves/auto_save', $rawBody, $auth['secret']);
        $this->call('POST', '/api/saves/slot_1', [], [], [], [
            'HTTP_AUTHORIZATION' => "Bearer {$auth['token']}",
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TIMESTAMP' => $sigForAutoSave['timestamp'],
            'HTTP_IDEMPOTENCY_KEY' => $sigForAutoSave['key'],
            'HTTP_X_SIGNATURE' => $sigForAutoSave['signature'],
        ], $rawBody)->assertStatus(403)->assertJsonPath('error.code', 'INVALID_SIGNATURE');
    }

    public function test_stale_and_future_timestamps_trigger_replay_detected(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();

        $oldTimestamp = (string) (time() - 120);
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'], timestamp: $oldTimestamp)
            ->assertStatus(403)
            ->assertJsonPath('error.code', 'REPLAY_DETECTED');

        $futureTimestamp = (string) (time() + 120);
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'], timestamp: $futureTimestamp)
            ->assertStatus(403)
            ->assertJsonPath('error.code', 'REPLAY_DETECTED');
    }

    public function test_idempotency_returns_cached_response_with_new_timestamp_and_rejects_reused_key(): void
    {
        Storage::fake('local');
        $auth = $this->loginUser();
        $key = (string) Str::uuid();
        $payload = $this->samplePayload(0, 1);

        $first = $this->sendSigned('/api/saves/auto_save', $payload, $auth['token'], $auth['secret'], timestamp: (string) (time() - 5), key: $key);
        $first->assertOk()->assertJsonPath('data.version', 1);

        // Legitimate retry with fresh timestamp and same Idempotency-Key
        $replay = $this->sendSigned('/api/saves/auto_save', $payload, $auth['token'], $auth['secret'], timestamp: (string) time(), key: $key);
        $replay->assertOk()
            ->assertHeader('Idempotent-Replay', 'true')
            ->assertJsonPath('data.version', 1);

        $reused = $this->sendSigned('/api/saves/auto_save', $this->samplePayload(0, 2), $auth['token'], $auth['secret'], key: $key);
        $reused->assertStatus(422)->assertJsonPath('error.code', 'IDEMPOTENCY_KEY_REUSED');
    }

    public function test_sanity_rules_r1_to_r8_and_spending_and_unknown_keys(): void
    {
        Storage::fake('local');
        config()->set('crown_of_ash.cooldown_enabled', false);
        $auth = $this->loginUser();

        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(0, 5, 100), $auth['token'], $auth['secret'])->assertOk();

        // R1: Turn regression
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 3, 100), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'TURN_REGRESSION');

        // R2: Turn jump > 5
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 20, 100), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'TURN_JUMP_TOO_LARGE');

        // R3: Same turn with resource gain
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 5, 110), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'RESOURCE_GAIN_WITHOUT_TURN');

        // R4: Negative resource -> 403 NEGATIVE_RESOURCE
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 6, -10), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'NEGATIVE_RESOURCE');

        // R5: Resource spike (wood + silver_sigil)
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 6, 99999), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'RESOURCE_SPIKE');
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 6, 105, 5), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'RESOURCE_SPIKE');

        // R7: Building spike (+5 levels in 1 turn, max is 2)
        $spikeBuildings = [
            ['slot' => 1, 'type' => 'Farm', 'level' => 3],
            ['slot' => 2, 'type' => 'Lumberyard', 'level' => 3],
        ];
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 6, 100, 1, $spikeBuildings), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'BUILDING_SPIKE');

        // R8: Losing unlocked sigil
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 6, 100, 1, [['slot' => 1, 'type' => 'Farm', 'level' => 1]], []), $auth['token'], $auth['secret'])
            ->assertStatus(403)->assertJsonPath('error.details.rule', 'INVALID_SIGIL');

        // Unknown key -> 422
        $extraPayload = $this->samplePayload(1, 6, 100);
        $extraPayload['game_data']['cheat_flag'] = true;
        $this->sendSigned('/api/saves/auto_save', $extraPayload, $auth['token'], $auth['secret'])
            ->assertStatus(422)->assertJsonPath('error.code', 'VALIDATION_FAILED');

        // Reset rate limiter for spending check since this test already sent 10 requests
        \Illuminate\Support\Facades\Cache::flush();

        // Spending resources (decreasing wood from 100 -> 40 on same turn) -> 200 OK
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(1, 5, 40), $auth['token'], $auth['secret'])
            ->assertOk()
            ->assertJsonPath('data.version', 2);
    }

    public function test_account_cooldown_blocks_after_threshold_high_tamper_logs(): void
    {
        Storage::fake('local');
        config()->set('crown_of_ash.cooldown_enabled', true);
        config()->set('crown_of_ash.cooldown_threshold', 3);
        $auth = $this->loginUser();

        for ($i = 0; $i < 3; $i++) {
            $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'], overrideSig: str_repeat('b', 64))
                ->assertStatus(403)
                ->assertJsonPath('error.code', 'INVALID_SIGNATURE');
        }

        // Next valid request is blocked with ACCOUNT_COOLDOWN
        $this->sendSigned('/api/saves/auto_save', $this->samplePayload(), $auth['token'], $auth['secret'])
            ->assertStatus(403)
            ->assertJsonPath('error.code', 'ACCOUNT_COOLDOWN');
    }
}
