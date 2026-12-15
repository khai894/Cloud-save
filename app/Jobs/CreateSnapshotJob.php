<?php

namespace App\Jobs;

use App\Models\GameSave;
use App\Models\SaveSnapshot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CreateSnapshotJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(
        public readonly int $gameSaveId,
        public readonly int $version,
        public readonly int $turnNumber,
        public readonly string $r2Path,
        public readonly string $checksum,
        public readonly ?string $note = null,
        public readonly bool $isMilestone = false,
    ) {}

    public function handle(): void
    {
        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        if (! $disk->exists($this->r2Path)) {
            return;
        }

        // Spec 5.5: Verify integrity by decompressing and checking SHA-256 checksum
        $compressed = $disk->get($this->r2Path);
        $json = is_string($compressed) ? @gzdecode($compressed) : false;
        if ($json === false || hash('sha256', $json) !== $this->checksum) {
            Log::error('CreateSnapshotJob checksum mismatch', [
                'game_save_id' => $this->gameSaveId,
                'version' => $this->version,
                'r2_path' => $this->r2Path,
            ]);

            return;
        }

        SaveSnapshot::firstOrCreate(
            [
                'game_save_id' => $this->gameSaveId,
                'version' => $this->version,
            ],
            [
                'turn_number' => $this->turnNumber,
                'r2_path' => $this->r2Path,
                'checksum' => $this->checksum,
                'note' => $this->note,
                'is_milestone' => $this->isMilestone,
                'created_at' => now(),
            ]
        );

        $this->pruneSnapshots(false, (int) config('crown_of_ash.max_auto_snapshots', 10));
        $this->pruneSnapshots(true, (int) config('crown_of_ash.max_milestone_snapshots', 20));
    }

    private function pruneSnapshots(bool $isMilestone, int $limit): void
    {
        $snapshots = SaveSnapshot::where('game_save_id', $this->gameSaveId)
            ->where('is_milestone', $isMilestone)
            ->orderByDesc('version')
            ->get();

        if ($snapshots->count() <= $limit) {
            return;
        }

        $toDelete = $snapshots->slice($limit);
        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        $currentPath = GameSave::where('id', $this->gameSaveId)->value('r2_path');

        foreach ($toDelete as $snap) {
            $path = $snap->r2_path;
            $snap->delete();

            if ($path !== $currentPath && ! SaveSnapshot::where('r2_path', $path)->exists()) {
                $disk->delete($path);
            }
        }
    }
}
