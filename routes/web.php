<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ShopController;
use App\Http\Middleware\DashboardAdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::post('/shop/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
Route::get('/shop/orders/{orderCode}/status', [ShopController::class, 'orderStatus'])->name('shop.order.status');
Route::post('/shop/orders/{orderCode}/simulate-sepay', [ShopController::class, 'simulateSepayPayment'])->name('shop.order.simulate');

Route::middleware(DashboardAdminAuth::class)->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/state', [DashboardController::class, 'state'])->name('dashboard.state');
    Route::get('/saves/{save}', [DashboardController::class, 'inspectSave'])->name('dashboard.inspect');
    Route::post('/saves/{save}/rollback/{snapshot}', [DashboardController::class, 'rollbackFromDashboard'])->name('dashboard.rollback');
    Route::post('/simulate', [DashboardController::class, 'simulate'])->name('dashboard.simulate');
});
