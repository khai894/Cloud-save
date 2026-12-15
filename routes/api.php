<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\SaveController;
use App\Http\Middleware\HandleIdempotency;
use App\Http\Middleware\LimitPayloadSize;
use App\Http\Middleware\VerifyHmacSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/saves/{slot}', [SaveController::class, 'store'])
        ->middleware(['throttle:10,1', LimitPayloadSize::class, VerifyHmacSignature::class, HandleIdempotency::class]);
    Route::get('/saves/{slot}', [SaveController::class, 'show'])
        ->middleware('throttle:60,1');
    Route::get('/saves/{slot}/snapshots', [SaveController::class, 'snapshots'])
        ->middleware('throttle:60,1');
    Route::post('/saves/{slot}/rollback/{snapshotId}', [SaveController::class, 'rollback'])
        ->middleware(['throttle:3,1', VerifyHmacSignature::class, HandleIdempotency::class]);

    Route::get('/leaderboard', [LeaderboardController::class, 'index'])
        ->middleware('throttle:60,1');
});
