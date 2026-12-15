<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GameSave;
use App\Models\SaveSnapshot;
use App\Models\TamperLog;
use App\Models\User;
use App\Services\LeaderboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly LeaderboardService $leaderboardService,
    ) {}

    public function home(): View
    {
        return view('wiki');
    }

    public function index(): View
    {
        $saves = GameSave::with('user')->latest('updated_at')->take(20)->get();
        $snapshots = SaveSnapshot::with('gameSave.user')->latest('created_at')->take(20)->get();
        $tamperLogs = TamperLog::with('user')->latest('created_at')->take(20)->get();
        $leaderboard = $this->leaderboardService->top(10);

        $stats = [
            'total_saves' => GameSave::count(),
            'total_snapshots' => SaveSnapshot::count(),
            'total_tamper' => TamperLog::where('severity', 'high')->count(),
            'total_conflicts' => TamperLog::where('reason', 'Force Overwrite')->count(),
        ];

        return view('dashboard', compact('saves', 'snapshots', 'tamperLogs', 'leaderboard', 'stats'));
    }

    public function inspectSave(GameSave $save): JsonResponse
    {
        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        $compressed = $disk->get($save->r2_path);
        $json = $compressed ? @gzdecode($compressed) : null;

        return response()->json([
            'slot' => $save->slot_name,
            'version' => $save->version,
            'r2_path' => $save->r2_path,
            'checksum' => $save->checksum,
            'game_data' => $json ? json_decode($json, true) : null,
        ]);
    }

    public function simulate(Request $request): JsonResponse
    {
        $action = $request->input('action', 'valid_save');
        $user = User::firstOrCreate(
            ['email' => 'player@test.com'],
            ['name' => 'Aurelia Heir', 'password' => Hash::make('123456')]
        );

        $tokenRecord = $user->tokens()->latest()->first();
        if (! $tokenRecord || ! $tokenRecord->session_secret_encrypted) {
            $secret = base64_encode(random_bytes(32));
            $newToken = $user->createToken('simulator', ['*'], now()->addHours(24));
            $newToken->accessToken->forceFill([
                'session_secret_encrypted' => Crypt::encryptString($secret),
            ])->save();
            $bearer = $newToken->plainTextToken;
        } else {
            $secret = Crypt::decryptString($tokenRecord->session_secret_encrypted);
            $newToken = $user->createToken('simulator', ['*'], now()->addHours(24));
            $newToken->accessToken->forceFill([
                'session_secret_encrypted' => Crypt::encryptString($secret),
            ])->save();
            $bearer = $newToken->plainTextToken;
        }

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

        $timestamp = (string) time();
        $idempotencyKey = (string) Str::uuid();

        if ($action === 'hack_resource') {
            $payload['game_data']['resources']['wood'] = 99999;
        } elseif ($action === 'turn_regression') {
            $payload['game_data']['turn_number'] = max(0, $turn - 2);
        } elseif ($action === 'conflict_409') {
            $payload['base_version'] = max(0, $baseVersion - 1);
        } elseif ($action === 'force_overwrite') {
            $payload['base_version'] = max(0, $baseVersion - 1);
            $payload['force_overwrite'] = true;
        } elseif ($action === 'replay_old') {
            $timestamp = (string) (time() - 120);
        }

        $rawBody = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $path = '/api/saves/auto_save';
        $signingString = implode("\n", ['POST', $path, $timestamp, $idempotencyKey, hash('sha256', $rawBody)]);
        $signature = hash_hmac('sha256', $signingString, $secret);

        if ($action === 'invalid_hmac') {
            $signature = str_repeat('deadbeef', 8);
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$bearer}",
            'Accept' => 'application/json',
            'X-Timestamp' => $timestamp,
            'Idempotency-Key' => $idempotencyKey,
            'X-Signature' => $signature,
        ])->withBody($rawBody, 'application/json')->post('http://127.0.0.1:8000' . $path);

        return response()->json([
            'action' => $action,
            'status' => $response->status(),
            'response' => $response->json(),
        ]);
    }
}
