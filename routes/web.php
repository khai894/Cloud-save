<?php

use App\Http\Controllers\Web\AccountAuthController;
use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ShopController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// Public Player Routes
Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::redirect('/game', '/');
Route::redirect('/wiki', '/');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/product/{sku}', [ShopController::class, 'show'])->name('shop.product');
Route::get('/shop/checkout', [ShopController::class, 'checkoutPage'])->name('shop.checkout.page');
Route::post('/shop/checkout', [ShopController::class, 'checkout'])
    ->middleware('throttle:shop-checkout')
    ->name('shop.checkout');
Route::get('/shop/orders/{orderCode}/status', [ShopController::class, 'orderStatus'])
    ->middleware('throttle:shop-status')
    ->name('shop.order.status');
Route::post('/shop/orders/{orderCode}/simulate-sepay', [ShopController::class, 'simulateSepayPayment'])
    ->middleware('throttle:shop-checkout')
    ->name('shop.order.simulate');
Route::post('/shop/feedback', [ShopController::class, 'submitFeedback'])
    ->middleware('throttle:shop-checkout')
    ->name('shop.feedback');

// Unified Player / Editor / Admin Account Authentication
Route::get('/login', [AccountAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AccountAuthController::class, 'login'])
    ->middleware('throttle:auth-login')
    ->name('login.submit');
Route::get('/register', [AccountAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AccountAuthController::class, 'register'])
    ->middleware('throttle:auth-login')
    ->name('register.submit');
Route::post('/logout', [AccountAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Player Account Pages (My Orders & Favorites — Riot Merch Style)
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::redirect('/', '/account/orders')->name('index');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::delete('/orders/{orderCode}', [AccountController::class, 'destroyOrder'])
        ->middleware('throttle:shop-checkout')
        ->name('orders.destroy');
    Route::get('/favorites', [AccountController::class, 'favorites'])->name('favorites');
    Route::post('/wishlist/toggle', [AccountController::class, 'toggleWishlist'])
        ->middleware('throttle:shop-status')
        ->name('wishlist.toggle');
});

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// Backwards-compatible redirect from /dashboard -> /admin
Route::redirect('/dashboard', '/admin')->name('dashboard');

// Protected Admin Portal (6 Workspaces)
Route::middleware(EnsureUserIsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/state', [DashboardController::class, 'state'])->name('state');

    // Cloud Saves & Snapshots
    Route::get('/saves/{save}', [DashboardController::class, 'inspectSave'])->name('saves.inspect');
    Route::post('/saves/{save}/snapshot', [DashboardController::class, 'createManualSnapshot'])->name('saves.snapshot');
    Route::post('/saves/{save}/rollback/{snapshot}', [DashboardController::class, 'rollbackFromDashboard'])->name('saves.rollback');

    // Orders & SePay
    Route::get('/orders/{order}', [DashboardController::class, 'inspectOrder'])->name('orders.inspect');
    Route::patch('/orders/{order}/status', [DashboardController::class, 'updateOrderStatus'])->name('orders.status');

    // Players & Security
    Route::get('/tamper-logs/{tamperLog}', [DashboardController::class, 'inspectTamperLog'])->name('tamper.inspect');
    Route::post('/players/{user}/clear-cooldown', [DashboardController::class, 'clearCooldown'])->name('players.clear_cooldown');
    Route::post('/players/{user}/revoke-tokens', [DashboardController::class, 'revokeUserTokens'])->name('players.revoke_tokens');

    // API Simulator
    Route::post('/simulate', [DashboardController::class, 'simulate'])->name('simulate');

    // System Maintenance
    Route::post('/system/rebuild-leaderboard', [DashboardController::class, 'rebuildLeaderboard'])->name('system.rebuild_leaderboard');
    Route::post('/system/prune-orphans', [DashboardController::class, 'runPruneOrphans'])->name('system.prune_orphans');
    Route::post('/system/prune-idempotency', [DashboardController::class, 'runPruneIdempotency'])->name('system.prune_idempotency');
});
