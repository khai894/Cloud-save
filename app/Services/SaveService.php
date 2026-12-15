<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Jobs\CreateSnapshotJob;
use App\Models\GameSave;
use App\Models\SaveSnapshot;
use App\Models\TamperLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class SaveService
{
    public function __construct(
        private readonly SanityValidator $sanityValidator,
        private readonly LeaderboardService $leaderboardService,
    ) {}

    public function validateSlot(string $slot): void
    {
        if (! in_array($slot, config('crown_of_ash.allowed_slots', []), true)) {
            throw new ApiException('VALIDATION_FAILED', "Slot '{$slot}' không hợp lệ.", 422);
        }
    }

    public function save(User $user, string $slot, array $payload): GameSave
    {
        $this->validateSlot($slot);

        $gameData = $payload['game_data'];
        $baseVersion = (int) $payload['base_version'];

        $currentSave = GameSave::where('user_id', $user->id)
            ->where('slot_name', $slot)
            ->first();
        $this->sanityValidator->validate($user, $slot, $gameData, $currentSave);

        $json = json_encode($gameData, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $checksum = hash('sha256', $json);
        $compressed = gzencode($json, 6);
        $fileSize = strlen($compressed);

        $diskName = config('crown_of_ash.save_disk', 'local');
        $disk = Storage::disk($diskName);
        $objectPath = sprintf('saves/%d/%s/%s.json.gz', $user->id, $slot, (string) Str::uuid());

        try {
            $uploaded = $disk->put($objectPath, $compressed);
            if (! $uploaded) {
                throw new ApiException('STORAGE_UNAVAILABLE', 'Không thể lưu file lên Cloud Storage.', 503);
            }
        } catch (ApiException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new ApiException('STORAGE_UNAVAILABLE', 'Lỗi kết nối Cloud Storage.', 503);
        }

        try {
            $saved = DB::transaction(function () use ($user, $slot, $baseVersion, $payload, $gameData, $objectPath, $checksum, $fileSize) {
                $existing = GameSave::where('user_id', $user->id)
                    ->where('slot_name', $slot)
                    ->first();

                if ($baseVersion === 0) {
                    if ($existing !== null) {
                        throw $this->conflictException($existing, $baseVersion);
                    }

                    return GameSave::create([
                        'user_id' => $user->id,
                        'slot_name' => $slot,
                        'version' => 1,
                        'turn_number' => (int) $gameData['turn_number'],
                        'resources' => $gameData['resources'],
                        'sanity_state' => [
                            'buildings' => $gameData['buildings'] ?? [],
                            'unlocked_sigils' => $gameData['unlocked_sigils'] ?? [],
                        ],
                        'r2_path' => $objectPath,
                        'checksum' => $checksum,
                        'file_size' => $fileSize,
                    ]);
                }

                if ($existing === null) {
                    throw new ApiException('SAVE_NOT_FOUND', 'Không tìm thấy bản save để cập nhật.', 404);
                }

                $forceOverwrite = (bool) ($payload['force_overwrite'] ?? false);

                $query = GameSave::where('id', $existing->id);
                if (! $forceOverwrite) {
                    $query->where('version', $baseVersion);
                }

                $affected = $query->update([
                    'version' => DB::raw('version + 1'),
                    'turn_number' => (int) $gameData['turn_number'],
                    'resources' => json_encode($gameData['resources']),
                    'sanity_state' => json_encode([
                        'buildings' => $gameData['buildings'] ?? [],
                        'unlocked_sigils' => $gameData['unlocked_sigils'] ?? [],
                    ]),
                    'r2_path' => $objectPath,
                    'checksum' => $checksum,
                    'file_size' => $fileSize,
                    'updated_at' => now(),
                ]);

                if ($affected === 0) {
                    $fresh = GameSave::find($existing->id);
                    throw $this->conflictException($fresh ?? $existing, $baseVersion);
                }

                if ($forceOverwrite) {
                    TamperLog::create([
                        'user_id' => $user->id,
                        'slot_name' => $slot,
                        'reason' => 'Force Overwrite',
                        'severity' => 'low',
                        'action_taken' => 'logged',
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'request_id' => request()->header('X-Request-Id'),
                    ]);
                }

                return GameSave::findOrFail($existing->id);
            });

            $milestone = $payload['milestone'] ?? null;
            CreateSnapshotJob::dispatch(
                $saved->id,
                $saved->version,
                $saved->turn_number,
                $saved->r2_path,
                $saved->checksum,
                $milestone ? "Milestone: {$milestone}" : null,
                $milestone !== null
            )->afterCommit();

            $this->leaderboardService->updateScore(
                $user,
                (int) ($gameData['resources']['silver_sigil'] ?? 0),
                $saved->turn_number
            );

            return $saved;
        } catch (Throwable $e) {
            try {
                $disk->delete($objectPath);
            } catch (Throwable) {
                // Best-effort cleanup; orphan job will handle leftovers.
            }

            throw $e;
        }
    }

    public function load(User $user, string $slot): array
    {
        $this->validateSlot($slot);

        $save = GameSave::where('user_id', $user->id)
            ->where('slot_name', $slot)
            ->first();

        if (! $save) {
            throw new ApiException('SAVE_NOT_FOUND', 'Chưa có bản save nào trong slot này.', 404);
        }

        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        $compressed = $disk->get($save->r2_path);

        if ($compressed === null) {
            throw new ApiException('SAVE_CORRUPTED', 'Không tìm thấy file save trên Storage.', 500);
        }

        $json = @gzdecode($compressed);
        if ($json === false || hash('sha256', $json) !== $save->checksum) {
            throw new ApiException('SAVE_CORRUPTED', 'File save bị hỏng hoặc sai checksum.', 500);
        }

        return [
            'save' => $save,
            'game_data' => json_decode($json, true, 512, JSON_THROW_ON_ERROR),
        ];
    }

    public function snapshots(User $user, string $slot): array
    {
        $this->validateSlot($slot);

        $save = GameSave::where('user_id', $user->id)
            ->where('slot_name', $slot)
            ->first();

        if (! $save) {
            throw new ApiException('SAVE_NOT_FOUND', 'Chưa có bản save nào trong slot này.', 404);
        }

        return SaveSnapshot::where('game_save_id', $save->id)
            ->orderByDesc('version')
            ->get()
            ->toArray();
    }

    public function rollback(User $user, string $slot, int $snapshotId, int $baseVersion): GameSave
    {
        $this->validateSlot($slot);

        $save = GameSave::where('user_id', $user->id)
            ->where('slot_name', $slot)
            ->first();

        if (! $save) {
            throw new ApiException('SAVE_NOT_FOUND', 'Không tìm thấy slot save.', 404);
        }

        $snapshot = SaveSnapshot::where('id', $snapshotId)
            ->where('game_save_id', $save->id)
            ->first();

        if (! $snapshot) {
            throw new ApiException('SNAPSHOT_NOT_FOUND', 'Không tìm thấy snapshot.', 404);
        }

        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        $compressed = $disk->get($snapshot->r2_path);
        if ($compressed === null) {
            throw new ApiException('SAVE_CORRUPTED', 'File snapshot không tồn tại trên Storage.', 500);
        }

        $json = @gzdecode($compressed);
        if ($json === false || hash('sha256', $json) !== $snapshot->checksum) {
            throw new ApiException('SAVE_CORRUPTED', 'File snapshot bị hỏng hoặc sai checksum.', 500);
        }

        $gameData = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $newPath = sprintf('saves/%d/%s/%s.json.gz', $user->id, $slot, (string) Str::uuid());
        $disk->put($newPath, $compressed);

        try {
            $updated = DB::transaction(function () use ($save, $baseVersion, $gameData, $newPath, $snapshot, $compressed) {
                $affected = GameSave::where('id', $save->id)
                    ->where('version', $baseVersion)
                    ->update([
                        'version' => DB::raw('version + 1'),
                        'turn_number' => (int) $gameData['turn_number'],
                        'resources' => json_encode($gameData['resources']),
                        'sanity_state' => json_encode([
                            'buildings' => $gameData['buildings'] ?? [],
                            'unlocked_sigils' => $gameData['unlocked_sigils'] ?? [],
                        ]),
                        'r2_path' => $newPath,
                        'checksum' => $snapshot->checksum,
                        'file_size' => strlen($compressed),
                        'updated_at' => now(),
                    ]);

                if ($affected === 0) {
                    $fresh = GameSave::find($save->id);
                    throw $this->conflictException($fresh ?? $save, $baseVersion);
                }

                return GameSave::findOrFail($save->id);
            });

            CreateSnapshotJob::dispatch(
                $updated->id,
                $updated->version,
                $updated->turn_number,
                $updated->r2_path,
                $updated->checksum,
                "Rollback to v{$snapshot->version}",
                false
            )->afterCommit();

            return $updated;
        } catch (Throwable $e) {
            try {
                $disk->delete($newPath);
            } catch (Throwable) {
            }
            throw $e;
        }
    }

    private function conflictException(GameSave $serverSave, int $clientBaseVersion): ApiException
    {
        return new ApiException(
            'VERSION_CONFLICT',
            'Save trên server mới hơn bản bạn đang giữ.',
            409,
            [
                'client_base_version' => $clientBaseVersion,
                'server_version' => $serverSave->version,
                'server_turn' => $serverSave->turn_number,
                'server_updated_at' => $serverSave->updated_at?->toIso8601String(),
                'server_checksum' => $serverSave->checksum,
            ]
        );
    }
}
