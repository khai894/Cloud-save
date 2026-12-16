<?php

namespace Tests\Feature;

use App\Jobs\CreateSnapshotJob;
use App\Jobs\PruneOrphansJob;
use App\Models\GameSave;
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

    public function test_save_dispatches_snapshot_job_and_rollback_creates_new_version_and_auto_snapshot(): void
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

        $save = GameSave::where('user_id', $auth['user']->id)->firstOrFail();

        // Job is idempotent when executed twice
        (new CreateSnapshotJob($save->id, 1, 1, $save->r2_path, $save->checksum, 'Milestone: before_boss', true))->handle();
        (new CreateSnapshotJob($save->id, 1, 1, $save->r2_path, $save->checksum, 'Milestone: before_boss', true))->handle();
        $this->assertDatabaseCount('save_snapshots', 1);

        $snapshot = SaveSnapshot::where('game_save_id', $save->id)->firstOrFail();

        // Save v2
        $v2Payload = $v1Payload;
        $v2Payload['base_version'] = 1;
        $v2Payload['milestone'] = null;
        $v2Payload['game_data']['turn_number'] = 2;
        $v2Payload['game_data']['resources']['wood'] = 110;

        $this->signedPost('/api/saves/auto_save', $v2Payload, $auth['token'], $auth['secret'])->assertOk()
            ->assertJsonPath('data.version', 2);

        // Stale base_version on rollback -> 409
        $this->signedPost("/api/saves/auto_save/rollback/{$snapshot->id}", ['base_version' => 1], $auth['token'], $auth['secret'])
            ->assertStatus(409)
            ->assertJsonPath('error.code', 'VERSION_CONFLICT');

        // Valid rollback -> creates v3 with v1 data + auto-snapshot of v2 + audit log
        $rollbackRes = $this->signedPost(
            "/api/saves/auto_save/rollback/{$snapshot->id}",
            ['base_version' => 2],
            $auth['token'],
            $auth['secret']
        );

        $rollbackRes->assertOk()
            ->assertJsonPath('data.version', 3)
            ->assertJsonPath('data.turn_number', 1);

        $this->assertDatabaseHas('save_snapshots', [
            'game_save_id' => $save->id,
            'version' => 2,
            'note' => 'Auto: before rollback',
        ]);

        $this->assertDatabaseHas('tamper_logs', [
            'user_id' => $auth['user']->id,
            'rule_code' => 'ROLLBACK',
            'severity' => 'low',
        ]);
    }

    public function test_snapshot_retention_keeps_10_auto_and_preserves_milestones(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $disk = Storage::disk('local');

        $json = json_encode(['turn_number' => 1]);
        $checksum = hash('sha256', $json);
        $compressed = gzencode($json);

        $save = GameSave::create([
            'user_id' => $user->id,
            'slot_name' => 'auto_save',
            'version' => 15,
            'turn_number' => 15,
            'resources' => ['wood' => 10, 'stone' => 10, 'food' => 10, 'silver_sigil' => 0],
            'r2_path' => 'saves/1/auto_save/current.json.gz',
            'checksum' => $checksum,
            'file_size' => strlen($compressed),
        ]);
        $disk->put($save->r2_path, $compressed);

        // Create 1 milestone + 12 auto snapshots via job
        $mPath = 'saves/1/auto_save/milestone.json.gz';
        $disk->put($mPath, $compressed);
        (new CreateSnapshotJob($save->id, 1, 1, $mPath, $checksum, 'Milestone: before_boss', true))->handle();

        for ($v = 2; $v <= 13; $v++) {
            $p = "saves/1/auto_save/v{$v}.json.gz";
            $disk->put($p, $compressed);
            (new CreateSnapshotJob($save->id, $v, $v, $p, $checksum, null, false))->handle();
        }

        $this->assertSame(10, SaveSnapshot::where('game_save_id', $save->id)->where('is_milestone', false)->count());
        $this->assertSame(1, SaveSnapshot::where('game_save_id', $save->id)->where('is_milestone', true)->count());
        $this->assertFalse($disk->exists('saves/1/auto_save/v2.json.gz'));
        $this->assertTrue($disk->exists($mPath));
    }

    public function test_prune_orphans_job_deletes_unreferenced_old_files(): void
    {
        Storage::fake('local');
        $disk = Storage::disk('local');
        $disk->put('saves/1/auto_save/orphan.json.gz', gzencode('{}'));

        // Run with olderThanHours = -1 so freshly created orphan is eligible in test
        (new PruneOrphansJob(-1))->handle();

        $this->assertFalse($disk->exists('saves/1/auto_save/orphan.json.gz'));
    }

    public function test_dashboard_redirects_to_admin_and_requires_admin_session(): void
    {
        $this->get('/dashboard')->assertRedirect('/admin');
        $this->get('/admin')->assertRedirect('/admin/login');

        $player = User::factory()->create(['is_admin' => false]);
        $this->actingAs($player)->get('/admin')->assertStatus(403);

        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }
}
