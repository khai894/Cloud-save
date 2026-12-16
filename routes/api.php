<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\SaveController;
use App\Http\Controllers\Api\SepayWebhookController;
use App\Http\Middleware\HandleIdempotency;
use App\Http\Middleware\LimitPayloadSize;
use App\Http\Middleware\VerifyHmacSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:auth-login');
Route::post('/webhooks/sepay', [SepayWebhookController::class, 'handle'])
    ->middleware(['throttle:sepay-webhook', LimitPayloadSize::class])
    ->name('webhooks.sepay');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/saves/{slot}', [SaveController::class, 'store'])
        ->middleware(['throttle:save-write', LimitPayloadSize::class, VerifyHmacSignature::class, HandleIdempotency::class]);
    Route::get('/saves/{slot}', [SaveController::class, 'show'])
        ->middleware('throttle:save-read');
    Route::get('/saves/{slot}/snapshots', [SaveController::class, 'snapshots'])
        ->middleware('throttle:save-read');
    Route::post('/saves/{slot}/rollback/{snapshotId}', [SaveController::class, 'rollback'])
        ->middleware(['throttle:save-rollback', LimitPayloadSize::class, VerifyHmacSignature::class, HandleIdempotency::class]);

    Route::get('/leaderboard', [LeaderboardController::class, 'index'])
        ->middleware('throttle:save-read');
});
