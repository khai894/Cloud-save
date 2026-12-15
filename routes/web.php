<?php

use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/saves/{save}', [DashboardController::class, 'inspectSave'])->name('dashboard.inspect');
Route::post('/dashboard/simulate', [DashboardController::class, 'simulate'])->name('dashboard.simulate');
