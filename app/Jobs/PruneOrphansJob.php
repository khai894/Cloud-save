<?php

namespace App\Jobs;

use App\Models\GameSave;
use App\Models\SaveSnapshot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class PruneOrphansJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $olderThanHours = 24,
    ) {}

    public function handle(): void
    {
        $disk = Storage::disk(config('crown_of_ash.save_disk', 'local'));
        $files = $disk->allFiles('saves');

        if (empty($files)) {
            return;
        }

        $referenced = array_flip(array_merge(
            GameSave::pluck('r2_path')->all(),
            SaveSnapshot::pluck('r2_path')->all(),
        ));

        $cutoff = now()->subHours($this->olderThanHours)->getTimestamp();

        foreach ($files as $file) {
            if (isset($referenced[$file])) {
                continue;
            }

            if ($disk->lastModified($file) < $cutoff) {
                $disk->delete($file);
            }
        }
    }
}
