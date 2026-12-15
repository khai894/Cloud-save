<?php

use App\Jobs\PruneExpiredIdempotencyKeysJob;
use App\Jobs\PruneOrphansJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new PruneOrphansJob(24))->dailyAt('03:00');
Schedule::job(new PruneExpiredIdempotencyKeysJob())->hourly();
