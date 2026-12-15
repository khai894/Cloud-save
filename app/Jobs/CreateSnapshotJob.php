<?php

namespace App\Jobs;

use App\Models\GameSave;
use App\Models\SaveSnapshot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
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

        $this->pruneAutoSnapshots();
    }

    private function pruneAutoSnapshots(): void
    {
        $autoSnapshots = SaveSnapshot::where('game_save_id', $this->gameSaveId)
            ->where('is_milestone', false)
            ->orderByDesc('version')
            ->get();

        if ($autoSnapshots->count() <= 10) {
            return;
        }

        $toDelete = $autoSnapshots->slice(10);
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
