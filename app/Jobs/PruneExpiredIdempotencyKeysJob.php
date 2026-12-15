<?php

namespace App\Jobs;

use App\Models\IdempotencyKey;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PruneExpiredIdempotencyKeysJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        IdempotencyKey::where('expires_at', '<', now())->delete();
    }
}
