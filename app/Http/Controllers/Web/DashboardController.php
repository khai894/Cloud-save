<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Jobs\PruneExpiredIdempotencyKeysJob;
use App\Jobs\PruneOrphansJob;
use App\Mail\OrderPaidMail;
use App\Models\GameSave;
use App\Models\IdempotencyKey;
use App\Models\Order;
use App\Models\SaveSnapshot;
use App\Models\TamperLog;
use App\Models\User;
use App\Services\LeaderboardService;
use App\Services\SaveService;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly LeaderboardService $leaderboardService,
        private readonly SaveService $saveService,
    ) {}

    public function home(): View
    {
        $leaderboard = $this->leaderboardService->top(15);

        return view('wiki', compact('leaderboard'));
    }

    public function index(): View
    {
        return view('dashboard', $this->collectDashboardData());
    }

    public function state(): JsonResponse
    {
        $data = $this->collectDashboardData();

        return response()->json([
            'stats' => $data['stats'],
            'tamper_by_rule' => $data['tamperByRule'],
            'leaderboard' => $data['leaderboard'],
            'saves' => $data['saves']->map(fn (GameSave $s) => [
                'id' => $s->id,
                'player' => $s->user->name ?? 'User #' . $s->user_id,
                'email' => $s->user->email ?? '-',
                'slot_name' => $s->slot_name,
                'version' => $s->version,
                'turn_number' => $s->turn_number,
                'file_size' => $s->file_size,
                'checksum' => substr($s->checksum, 0, 12) . '…',
                'updated_at' => $s->updated_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m'),
                'snapshots_count' => $s->snapshots_count,
            ]),
            'orders' => $data['orders']->map(fn (Order $o) => [
                'id' => $o->id,
                'order_code' => $o->order_code,
                'customer_name' => $o->customer_name,
                'phone' => $o->phone,
                'total_vnd' => $o->total_vnd,
                'paid_amount' => $o->paid_amount,
                'status' => $o->status,
                'sepay_gateway' => $o->sepay_gateway ?? '-',
                'sepay_reference_code' => $o->sepay_reference_code ?? '-',
                'created_at' => $o->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y'),
                'paid_at' => $o->paid_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y'),
            ]),
            'players' => $data['players'],
            'tamper_logs' => $data['tamperLogs']->map(fn (TamperLog $l) => [
                'id' => $l->id,
                'created_at' => $l->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m'),
                'player' => $l->user->name ?? 'Guest',
                'slot_name' => $l->slot_name ?? '-',
                'reason' => $l->reason,
                'rule_code' => $l->rule_code ?? '-',
                'severity' => $l->severity,
                'action_taken' => $l->action_taken,
                'ip_address' => $l->ip_address ?? '-',
                'request_id' => $l->request_id ? substr($l->request_id, 0, 8) : '-',
            ]),
            'system' => $data['systemInfo'],
        ]);
    }

    public function inspectSave(GameSave $save): JsonResponse
    {
        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        $compressed = $disk->get($save->r2_path);
        $json = $compressed ? @gzdecode($compressed) : null;

        $snapshots = SaveSnapshot::where('game_save_id', $save->id)
            ->orderByDesc('version')
            ->get()
            ->map(fn (SaveSnapshot $snap) => [
                'id' => $snap->id,
                'version' => $snap->version,
                'turn_number' => $snap->turn_number,
                'note' => $snap->note ?? 'Auto Snapshot',
                'is_milestone' => (bool) $snap->is_milestone,
                'checksum' => substr($snap->checksum, 0, 12) . '…',
                'created_at' => $snap->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m'),
            ]);

        return response()->json([
            'id' => $save->id,
            'player' => $save->user->name ?? 'User #' . $save->user_id,
            'slot' => $save->slot_name,
            'version' => $save->version,
            'turn_number' => $save->turn_number,
            'r2_path' => $save->r2_path,
            'checksum' => $save->checksum,
            'file_size' => $save->file_size,
            'updated_at' => $save->updated_at?->toIso8601String(),
            'game_data' => $json ? json_decode($json, true) : null,
            'snapshots' => $snapshots,
        ]);
    }

    public function createManualSnapshot(GameSave $save): JsonResponse
    {
        $snapshot = SaveSnapshot::firstOrCreate(
            [
                'game_save_id' => $save->id,
                'version' => $save->version,
            ],
            [
                'turn_number' => $save->turn_number,
                'r2_path' => $save->r2_path,
                'checksum' => $save->checksum,
                'note' => 'Admin manual snapshot',
                'is_milestone' => true,
                'created_at' => now(),
            ]
        );

        return response()->json([
            'status' => 200,
            'message' => "Đã lưu Snapshot mốc cho v{$snapshot->version} (slot {$save->slot_name}).",
            'snapshot_id' => $snapshot->id,
        ]);
    }

    public function rollbackFromDashboard(GameSave $save, SaveSnapshot $snapshot): JsonResponse
    {
        if ($snapshot->game_save_id !== $save->id) {
            return response()->json(['error' => 'Snapshot không thuộc bản save này.'], 422);
        }

        $updated = $this->saveService->rollback($save->user, $save->slot_name, $snapshot->id, $save->version);

        return response()->json([
            'status' => 200,
            'message' => "Đã rollback slot {$updated->slot_name} về nội dung v{$snapshot->version} (tạo v{$updated->version}).",
            'data' => [
                'version' => $updated->version,
                'turn_number' => $updated->turn_number,
                'checksum' => $updated->checksum,
            ],
        ]);
    }

    public function inspectOrder(Order $order): JsonResponse
    {
        return response()->json([
            'id' => $order->id,
            'order_code' => $order->order_code,
            'customer_name' => $order->customer_name,
            'email' => $order->email,
            'phone' => $order->phone,
            'address' => $order->address,
            'items' => $order->items,
            'total_vnd' => $order->total_vnd,
            'paid_amount' => $order->paid_amount,
            'status' => $order->status,
            'sepay_transaction_id' => $order->sepay_transaction_id,
            'sepay_gateway' => $order->sepay_gateway,
            'sepay_reference_code' => $order->sepay_reference_code,
            'sepay_payload' => $order->sepay_payload,
            'created_at' => $order->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y'),
            'paid_at' => $order->paid_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y'),
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'underpaid', 'paid', 'shipped', 'cancelled'])],
        ]);

        $wasPaid = $order->status === 'paid';
        $updates = ['status' => $validated['status']];
        if ($validated['status'] === 'paid' && ! $order->paid_at) {
            $updates['paid_at'] = now();
            if ($order->paid_amount < $order->total_vnd) {
                $updates['paid_amount'] = $order->total_vnd;
            }
        }

        $order->update($updates);

        if (! $wasPaid && $order->status === 'paid' && ! empty($order->email)) {
            try {
                Mail::to($order->email)->queue(new OrderPaidMail($order->fresh()));
            } catch (\Throwable) {
            }
        }

        return response()->json([
            'status' => 200,
            'message' => "Đã cập nhật đơn {$order->order_code} sang trạng thái {$order->status}.",
            'order' => [
                'id' => $order->id,
                'status' => $order->status,
            ],
        ]);
    }

    public function inspectTamperLog(TamperLog $tamperLog): JsonResponse
    {
        return response()->json([
            'id' => $tamperLog->id,
            'player' => $tamperLog->user?->name ?? 'Guest',
            'email' => $tamperLog->user?->email ?? '-',
            'slot_name' => $tamperLog->slot_name ?? '-',
            'reason' => $tamperLog->reason,
            'rule_code' => $tamperLog->rule_code ?? '-',
            'severity' => $tamperLog->severity,
            'action_taken' => $tamperLog->action_taken,
            'ip_address' => $tamperLog->ip_address ?? '-',
            'user_agent' => $tamperLog->user_agent ?? '-',
            'request_id' => $tamperLog->request_id ?? '-',
            'payload_snippet' => $tamperLog->payload_snippet,
            'created_at' => $tamperLog->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y'),
        ]);
    }

    public function clearCooldown(User $user): JsonResponse
    {
        try {
            Cache::forget("coa:cooldown:{$user->id}");
        } catch (\Throwable) {
        }

        return response()->json([
            'status' => 200,
            'message' => "Đã gỡ Cooldown cho tài khoản {$user->name} ({$user->email}).",
        ]);
    }

    public function revokeUserTokens(User $user): JsonResponse
    {
        $count = $user->tokens()->count();
        $user->tokens()->delete();

        try {
            Cache::forget("coa:simulator:creds:{$user->id}");
        } catch (\Throwable) {
        }

        return response()->json([
            'status' => 200,
            'message' => "Đã thu hồi {$count} Sanctum token của {$user->name}.",
        ]);
    }

    public function rebuildLeaderboard(): JsonResponse
    {
        $count = $this->leaderboardService->rebuildFromDatabase();

        return response()->json([
            'status' => 200,
            'message' => "Đã đồng bộ lại Redis Leaderboard từ Database ({$count} người chơi).",
        ]);
    }

    public function runPruneOrphans(): JsonResponse
    {
        (new PruneOrphansJob(24))->handle();

        return response()->json([
            'status' => 200,
            'message' => 'Đã chạy xong PruneOrphansJob (dọn object mồ côi > 24h trên Storage).',
        ]);
    }

    public function runPruneIdempotency(): JsonResponse
    {
        $before = IdempotencyKey::count();
        (new PruneExpiredIdempotencyKeysJob())->handle();
        $deleted = max(0, $before - IdempotencyKey::count());

        return response()->json([
            'status' => 200,
            'message' => "Đã dọn {$deleted} bản ghi idempotency_keys hết hạn.",
        ]);
    }

    public function simulate(Request $request): JsonResponse
    {
        $action = (string) $request->input('action', 'valid_save');
        $user = User::firstOrCreate(
            ['email' => 'player@test.com'],
            ['name' => 'Aurelia Heir', 'password' => Hash::make('123456')]
        );

        if (in_array($action, ['valid_save', 'force_overwrite', 'rollback'], true)) {
            try {
                Cache::forget("coa:cooldown:{$user->id}");
            } catch (\Throwable) {
            }
        }

        [$bearer, $secret] = $this->getOrCreateSimulatorCredentials($user);
        $baseUrl = rtrim((string) config('app.url', 'http://127.0.0.1:8000'), '/');
        $apiBase = str_replace('localhost', '127.0.0.1', $baseUrl);

        $currentSave = GameSave::where('user_id', $user->id)->where('slot_name', 'auto_save')->first();
        $baseVersion = $currentSave?->version ?? 0;
        $turn = ($currentSave?->turn_number ?? 0) + 1;
        $wood = ($currentSave?->resources['wood'] ?? 90) + 10;
        $sigil = ($currentSave?->resources['silver_sigil'] ?? 1);

        $payload = [
            'base_version' => $baseVersion,
            'force_overwrite' => false,
            'milestone' => $action === 'valid_save' ? 'before_boss' : null,
            'game_data' => [
                'turn_number' => $turn,
                'phase' => 'DAY_KINGDOM',
                'resources' => [
                    'wood' => $wood,
                    'stone' => 50,
                    'food' => 120,
                    'silver_sigil' => $sigil,
                ],
                'buildings' => [['slot' => 1, 'type' => 'Farm', 'level' => 1]],
                'unlocked_sigils' => ['sigil_ember'],
            ],
        ];

        $path = '/api/saves/auto_save';
        $startedAt = microtime(true);

        if ($action === 'parallel_conflict') {
            if (! $currentSave) {
                $this->sendSignedRequest($apiBase, $path, $payload, $bearer, $secret);
                $currentSave = GameSave::where('user_id', $user->id)->where('slot_name', 'auto_save')->first();
                $payload['base_version'] = $currentSave?->version ?? 1;
                $payload['game_data']['turn_number'] = ($currentSave?->turn_number ?? 1) + 1;
            }

            $p1 = $payload;
            $p2 = $payload;
            $p2['game_data']['resources']['stone'] = 45;

            $req1 = $this->buildSignedHeaders($path, $p1, $bearer, $secret);
            $req2 = $this->buildSignedHeaders($path, $p2, $bearer, $secret);

            $responses = Http::pool(fn (Pool $pool) => [
                $pool->as('device_a')->withHeaders($req1['headers'])->withBody($req1['rawBody'], 'application/json')->post($apiBase . $path),
                $pool->as('device_b')->withHeaders($req2['headers'])->withBody($req2['rawBody'], 'application/json')->post($apiBase . $path),
            ]);

            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

            return response()->json([
                'action' => $action,
                'status' => 409,
                'duration_ms' => $durationMs,
                'request' => [
                    'method' => 'POST (2× Parallel)',
                    'path' => $path,
                    'base_version' => $payload['base_version'],
                ],
                'response' => [
                    'device_a' => ['status' => $responses['device_a']->status(), 'body' => $responses['device_a']->json()],
                    'device_b' => ['status' => $responses['device_b']->status(), 'body' => $responses['device_b']->json()],
                ],
                'latest_tamper_log' => $this->latestTamperLog($user->id),
            ]);
        }

        if ($action === 'replay_recent') {
            $signed = $this->buildSignedHeaders($path, $payload, $bearer, $secret);
            $first = Http::withHeaders($signed['headers'])->withBody($signed['rawBody'], 'application/json')->post($apiBase . $path);
            $second = Http::withHeaders($signed['headers'])->withBody($signed['rawBody'], 'application/json')->post($apiBase . $path);
            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

            return response()->json([
                'action' => $action,
                'status' => $second->status(),
                'duration_ms' => $durationMs,
                'idempotent_replay' => $second->header('Idempotent-Replay') === 'true',
                'request' => [
                    'method' => 'POST (2× Same Key)',
                    'path' => $path,
                    'idempotency_key' => $signed['headers']['Idempotency-Key'],
                ],
                'response' => [
                    'first_call' => ['status' => $first->status(), 'version' => $first->json('data.version')],
                    'replay_call' => [
                        'status' => $second->status(),
                        'idempotent_replay_header' => $second->header('Idempotent-Replay'),
                        'body' => $second->json(),
                    ],
                ],
                'latest_tamper_log' => null,
            ]);
        }

        if ($action === 'spam_429') {
            $results = [];
            $lastStatus = 200;
            $lastBody = null;
            $retryAfter = null;

            for ($i = 1; $i <= 12; $i++) {
                $spamPayload = $payload;
                $spamPayload['base_version'] = 999;
                $signed = $this->buildSignedHeaders($path, $spamPayload, $bearer, $secret);
                $res = Http::withHeaders($signed['headers'])->withBody($signed['rawBody'], 'application/json')->post($apiBase . $path);
                $results[] = "Req #{$i}: HTTP {$res->status()}";
                $lastStatus = $res->status();
                $lastBody = $res->json();
                if ($res->status() === 429) {
                    $retryAfter = $res->header('Retry-After');
                    break;
                }
            }

            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

            return response()->json([
                'action' => $action,
                'status' => $lastStatus,
                'duration_ms' => $durationMs,
                'request' => ['method' => 'POST (Burst 12×)', 'path' => $path],
                'response' => [
                    'summary' => $results,
                    'retry_after' => $retryAfter,
                    'last_response' => $lastBody,
                ],
                'latest_tamper_log' => $this->latestTamperLog($user->id),
            ]);
        }

        if ($action === 'rollback') {
            if (! $currentSave) {
                return response()->json([
                    'action' => $action,
                    'status' => 404,
                    'duration_ms' => 0,
                    'request' => ['method' => 'POST', 'path' => '/api/saves/auto_save/rollback/{id}'],
                    'response' => ['error' => ['code' => 'SAVE_NOT_FOUND', 'message' => 'Hãy bấm "1. Gửi Save hợp lệ" ít nhất 1 lần trước khi Rollback.']],
                ]);
            }

            $snapshot = SaveSnapshot::where('game_save_id', $currentSave->id)->orderBy('version')->first();
            if (! $snapshot) {
                return response()->json([
                    'action' => $action,
                    'status' => 404,
                    'duration_ms' => 0,
                    'request' => ['method' => 'POST', 'path' => '/api/saves/auto_save/rollback/{id}'],
                    'response' => ['error' => ['code' => 'SNAPSHOT_NOT_FOUND', 'message' => 'Chưa có snapshot nào.']],
                ]);
            }

            $rollbackPath = "/api/saves/auto_save/rollback/{$snapshot->id}";
            $rollbackPayload = ['base_version' => $currentSave->version];
            $signed = $this->buildSignedHeaders($rollbackPath, $rollbackPayload, $bearer, $secret);
            $res = Http::withHeaders($signed['headers'])->withBody($signed['rawBody'], 'application/json')->post($apiBase . $rollbackPath);
            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

            return response()->json([
                'action' => $action,
                'status' => $res->status(),
                'duration_ms' => $durationMs,
                'request' => [
                    'method' => 'POST',
                    'path' => $rollbackPath,
                    'body' => $rollbackPayload,
                ],
                'response' => $res->json(),
                'latest_tamper_log' => $this->latestTamperLog($user->id),
            ]);
        }

        $timestamp = (string) time();
        $tamperBodyAfterSign = false;

        if ($action === 'hack_resource') {
            $payload['game_data']['resources']['wood'] = 99999;
        } elseif ($action === 'turn_regression') {
            $payload['game_data']['turn_number'] = max(0, ($currentSave?->turn_number ?? 2) - 1);
            if ($currentSave === null) {
                $payload['game_data']['resources']['wood'] = -50;
            }
        } elseif ($action === 'conflict_409') {
            $payload['base_version'] = max(0, $baseVersion - 1);
        } elseif ($action === 'force_overwrite') {
            $payload['base_version'] = max(0, $baseVersion - 1);
            $payload['force_overwrite'] = true;
        } elseif ($action === 'replay_old') {
            $timestamp = (string) (time() - 300);
        } elseif ($action === 'invalid_hmac') {
            $tamperBodyAfterSign = true;
        }

        $signed = $this->buildSignedHeaders($path, $payload, $bearer, $secret, $timestamp);
        $wireBody = $signed['rawBody'];
        if ($tamperBodyAfterSign) {
            $wireBody = str_replace('"wood":' . $wood, '"wood":' . ($wood + 1), $wireBody);
        }

        $response = Http::withHeaders($signed['headers'])
            ->withBody($wireBody, 'application/json')
            ->post($apiBase . $path);

        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

        return response()->json([
            'action' => $action,
            'status' => $response->status(),
            'duration_ms' => $durationMs,
            'idempotent_replay' => $response->header('Idempotent-Replay') === 'true',
            'request' => [
                'method' => 'POST',
                'path' => $path,
                'headers' => [
                    'X-Timestamp' => $signed['headers']['X-Timestamp'],
                    'Idempotency-Key' => $signed['headers']['Idempotency-Key'],
                    'X-Signature' => substr($signed['headers']['X-Signature'], 0, 16) . '…',
                ],
                'body' => $payload,
            ],
            'response' => $response->json(),
            'latest_tamper_log' => $this->latestTamperLog($user->id),
        ]);
    }

    private function collectDashboardData(): array
    {
        $saves = GameSave::with('user')
            ->withCount('snapshots')
            ->latest('updated_at')
            ->take(30)
            ->get();

        $orders = Order::latest('created_at')->take(40)->get();
        $tamperLogs = TamperLog::with('user')->latest('created_at')->take(50)->get();
        $leaderboard = $this->leaderboardService->top(15);

        $players = User::withCount(['gameSaves', 'tamperLogs', 'tokens'])
            ->latest('id')
            ->take(40)
            ->get()
            ->map(function (User $u) {
                $inCooldown = false;
                try {
                    $inCooldown = Cache::has("coa:cooldown:{$u->id}");
                } catch (\Throwable) {
                }

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'is_admin' => (bool) $u->is_admin,
                    'saves_count' => $u->game_saves_count,
                    'tamper_count' => $u->tamper_logs_count,
                    'tokens_count' => $u->tokens_count,
                    'in_cooldown' => $inCooldown,
                    'created_at' => $u->created_at?->format('d/m/Y'),
                ];
            })->all();

        $tamperByRule = TamperLog::select('rule_code', DB::raw('COUNT(*) as total'))
            ->whereNotNull('rule_code')
            ->groupBy('rule_code')
            ->orderByDesc('total')
            ->take(6)
            ->get()
            ->map(fn ($r) => ['rule_code' => $r->rule_code, 'total' => (int) $r->total])
            ->all();

        $stats = [
            'total_saves' => GameSave::count(),
            'total_size_kb' => round((float) GameSave::sum('file_size') / 1024, 2),
            'total_snapshots' => SaveSnapshot::count(),
            'total_tamper' => TamperLog::where('severity', 'high')->count(),
            'total_conflicts' => TamperLog::where('rule_code', 'VERSION_CONFLICT')->count(),
            'total_force_overwrites' => TamperLog::where('rule_code', 'FORCE_OVERWRITE')->count(),
            'orders_total' => Order::count(),
            'orders_paid' => Order::whereIn('status', ['paid', 'shipped'])->count(),
            'orders_pending' => Order::whereIn('status', ['pending', 'underpaid'])->count(),
            'revenue_vnd' => (int) Order::whereIn('status', ['paid', 'shipped'])->sum('paid_amount'),
            'idempotency_count' => IdempotencyKey::count(),
        ];

        $systemInfo = [
            'save_disk' => config('crown_of_ash.save_disk', 'local'),
            'r2_bucket' => config('filesystems.disks.r2.bucket') ?: '(chưa đặt)',
            'queue_connection' => config('queue.default'),
            'cache_store' => config('cache.default'),
            'sepay_bank' => config('sepay.bank'),
            'sepay_account' => config('sepay.account_number'),
            'sepay_webhook_configured' => trim((string) config('sepay.webhook_api_key', '')) !== '',
            'cooldown_enabled' => (bool) config('crown_of_ash.cooldown_enabled', true),
        ];

        return compact('saves', 'orders', 'players', 'tamperLogs', 'tamperByRule', 'leaderboard', 'stats', 'systemInfo');
    }

    private function getOrCreateSimulatorCredentials(User $user): array
    {
        $cacheKey = "coa:simulator:creds:{$user->id}";

        try {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && isset($cached['bearer'], $cached['secret'])) {
                $tokenId = explode('|', $cached['bearer'])[0] ?? null;
                if ($tokenId && $user->tokens()->where('id', $tokenId)->exists()) {
                    return [$cached['bearer'], $cached['secret']];
                }
            }
        } catch (\Throwable) {
        }

        $user->tokens()->where('name', 'simulator')->delete();

        $secret = base64_encode(random_bytes(32));
        $newToken = $user->createToken('simulator', ['*'], now()->addHours(24));
        $newToken->accessToken->forceFill([
            'session_secret_encrypted' => Crypt::encryptString($secret),
        ])->save();

        try {
            Cache::put($cacheKey, [
                'bearer' => $newToken->plainTextToken,
                'secret' => $secret,
            ], now()->addHours(12));
        } catch (\Throwable) {
        }

        return [$newToken->plainTextToken, $secret];
    }

    private function buildSignedHeaders(string $path, array $payload, string $bearer, string $secret, ?string $timestamp = null): array
    {
        $timestamp ??= (string) time();
        $idempotencyKey = (string) Str::uuid();
        $rawBody = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $signingString = implode("\n", ['POST', $path, $timestamp, $idempotencyKey, hash('sha256', $rawBody)]);
        $signature = hash_hmac('sha256', $signingString, $secret);

        return [
            'rawBody' => $rawBody,
            'headers' => [
                'Authorization' => "Bearer {$bearer}",
                'Accept' => 'application/json',
                'X-Timestamp' => $timestamp,
                'Idempotency-Key' => $idempotencyKey,
                'X-Signature' => $signature,
            ],
        ];
    }

    private function sendSignedRequest(string $apiBase, string $path, array $payload, string $bearer, string $secret)
    {
        $signed = $this->buildSignedHeaders($path, $payload, $bearer, $secret);

        return Http::withHeaders($signed['headers'])
            ->withBody($signed['rawBody'], 'application/json')
            ->post($apiBase . $path);
    }

    private function latestTamperLog(int $userId): ?array
    {
        $log = TamperLog::where('user_id', $userId)->latest('id')->first();
        if (! $log) {
            return null;
        }

        return [
            'reason' => $log->reason,
            'rule_code' => $log->rule_code,
            'severity' => $log->severity,
            'action_taken' => $log->action_taken,
            'request_id' => $log->request_id,
            'created_at' => $log->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m'),
        ];
    }
}
