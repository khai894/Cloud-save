<?php

namespace Tests\Feature;

use App\Models\GameSave;
use App\Models\Order;
use App\Models\TamperLog;
use App\Models\User;
use App\Services\LeaderboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $email = 'admin@crownofash.local', string $password = 'admin123456'): User
    {
        $admin = User::factory()->create([
            'name' => 'Admin Tester',
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $admin->is_admin = true;
        $admin->save();

        return $admin;
    }

    public function test_security_headers_are_present_on_web_and_api_responses(): void
    {
        $web = $this->get('/');
        $web->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('X-Request-Id');
        $this->assertFalse($web->headers->has('X-Powered-By'));

        $player = User::factory()->create(['password' => Hash::make('secret123')]);
        $token = $this->postJson('/api/auth/login', [
            'email' => $player->email,
            'password' => 'secret123',
        ])->assertOk()->json('data.token');

        $api = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/leaderboard');
        $api->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Request-Id')
            ->assertJsonStructure(['data', 'request_id']);
    }

    public function test_sepay_webhook_fails_closed_when_api_key_is_not_configured(): void
    {
        config()->set('sepay.webhook_api_key', '');

        $this->postJson('/api/webhooks/sepay', [
            'id' => 1001,
            'transferType' => 'in',
            'transferAmount' => 2000,
            'content' => 'COA261216ABCDEF12',
        ])->assertStatus(503)
            ->assertJsonPath('success', false);
    }

    public function test_admin_login_logout_and_role_enforcement(): void
    {
        $admin = $this->createAdmin();
        $player = User::factory()->create([
            'email' => 'regular@crownofash.local',
            'password' => Hash::make('secret123'),
        ]);

        // Non-admin cannot log into /admin/login
        $this->post('/admin/login', [
            'email' => $player->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin logs in successfully
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'admin123456',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        // Admin state endpoint returns all 6-workspace datasets
        $this->getJson('/admin/state')
            ->assertOk()
            ->assertJsonStructure([
                'stats',
                'saves',
                'orders',
                'players',
                'tamper_logs',
                'leaderboard',
                'system',
            ]);

        // Admin logout clears session
        $this->post('/admin/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_workspace_management_actions(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $player = User::factory()->create(['name' => 'Test Commander']);
        $player->createToken('game-client');

        $payloadJson = json_encode(['turn_number' => 5, 'resources' => ['wood' => 100, 'stone' => 50, 'food' => 80, 'silver_sigil' => 12]]);
        $compressed = gzencode($payloadJson);
        $path = "saves/{$player->id}/auto_save/current.json.gz";
        Storage::disk('local')->put($path, $compressed);

        $save = GameSave::create([
            'user_id' => $player->id,
            'slot_name' => 'auto_save',
            'version' => 3,
            'turn_number' => 5,
            'resources' => ['wood' => 100, 'stone' => 50, 'food' => 80, 'silver_sigil' => 12],
            'r2_path' => $path,
            'checksum' => hash('sha256', $payloadJson),
            'file_size' => strlen($compressed),
        ]);

        $order = Order::create([
            'order_code' => 'COA261216ABCD1234',
            'customer_name' => 'Khach Hang',
            'email' => 'khach@example.com',
            'phone' => '0901234567',
            'address' => 'Ha Noi',
            'items' => [['sku' => 'COA-ART-02', 'name' => 'Artbook', 'variant' => 'Test', 'qty' => 1, 'unit_price' => 2000]],
            'total_vnd' => 2000,
            'status' => 'pending',
        ]);

        $tamper = TamperLog::create([
            'user_id' => $player->id,
            'reason' => 'Resource spike detected',
            'rule_code' => 'R4_RESOURCE_SPIKE',
            'severity' => 'high',
            'action_taken' => 'rejected',
            'request_id' => (string) Str::uuid(),
            'ip_address' => '127.0.0.1',
            'payload_snippet' => '{"wood":99999}',
        ]);

        Cache::put("coa:cooldown:{$player->id}", now()->addMinutes(15)->timestamp, 900);

        // 1. Manual snapshot
        $this->actingAs($admin)
            ->postJson("/admin/saves/{$save->id}/snapshot")
            ->assertOk()
            ->assertJsonPath('status', 200)
            ->assertJsonStructure(['snapshot_id', 'message']);
        $this->assertDatabaseHas('save_snapshots', [
            'game_save_id' => $save->id,
            'note' => 'Admin manual snapshot',
            'is_milestone' => true,
        ]);

        // 2. Inspect order & update status
        $this->actingAs($admin)
            ->getJson("/admin/orders/{$order->id}")
            ->assertOk()
            ->assertJsonPath('order_code', 'COA261216ABCD1234');

        $this->actingAs($admin)
            ->patchJson("/admin/orders/{$order->id}/status", ['status' => 'paid'])
            ->assertOk()
            ->assertJsonPath('order.status', 'paid');
        $this->assertSame('paid', $order->fresh()->status);

        // 3. Inspect tamper log payload
        $this->actingAs($admin)
            ->getJson("/admin/tamper-logs/{$tamper->id}")
            ->assertOk()
            ->assertJsonPath('rule_code', 'R4_RESOURCE_SPIKE')
            ->assertJsonPath('payload_snippet', '{"wood":99999}');

        // 4. Clear cooldown & revoke player tokens
        $this->actingAs($admin)
            ->postJson("/admin/players/{$player->id}/clear-cooldown")
            ->assertOk()
            ->assertJsonPath('status', 200);
        $this->assertFalse(Cache::has("coa:cooldown:{$player->id}"));

        $this->actingAs($admin)
            ->postJson("/admin/players/{$player->id}/revoke-tokens")
            ->assertOk()
            ->assertJsonPath('status', 200);
        $this->assertSame(0, $player->tokens()->count());

        // 5. Rebuild leaderboard & confirm phpredis WITHSCORES returns real player (not Player #0)
        $this->actingAs($admin)
            ->postJson('/admin/system/rebuild-leaderboard')
            ->assertOk()
            ->assertJsonPath('status', 200);

        $top = app(LeaderboardService::class)->top(10);
        $this->assertNotEmpty($top);
        $this->assertSame($player->id, $top[0]['user_id']);
        $this->assertSame('Test Commander', $top[0]['player_name']);
        $this->assertSame(12, $top[0]['silver_sigil']);
    }

    public function test_get_save_returns_304_before_reading_storage_when_etag_matches(): void
    {
        Storage::fake('local');

        $player = User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $player->email,
            'password' => 'secret123',
        ])->assertOk();

        $token = $login->json('data.token');
        $checksum = hash('sha256', '{"turn_number":3}');

        // Intentionally do NOT write the file to Storage::fake('local') —
        // if SaveService tried to read from storage before checking If-None-Match, it would fail with 500!
        GameSave::create([
            'user_id' => $player->id,
            'slot_name' => 'auto_save',
            'version' => 4,
            'turn_number' => 3,
            'resources' => ['wood' => 10, 'stone' => 10, 'food' => 10, 'silver_sigil' => 1],
            'r2_path' => "saves/{$player->id}/auto_save/missing_on_disk.json.gz",
            'checksum' => $checksum,
            'file_size' => 42,
        ]);

        $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'If-None-Match' => "\"{$checksum}\"",
        ])->getJson('/api/saves/auto_save')
            ->assertStatus(304)
            ->assertHeader('ETag', $checksum);
    }
}
