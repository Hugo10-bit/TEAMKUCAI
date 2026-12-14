<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\WorldController;
use App\Http\Controllers\HomeController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Public Live World API (matches teamsef.com polling endpoints)
Route::get('/api/world', [WorldController::class, 'show'])->name('api.world');
Route::get('/api/world/name', [WorldController::class, 'name'])->name('api.world.name');
Route::post('/api/world/update', [WorldController::class, 'update'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('api.world.update');

// Admin Authentication & Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/world', [DashboardController::class, 'updateWorld'])->name('world.update');
        Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

        Route::post('/events', [DashboardController::class, 'storeEvent'])->name('events.store');
        Route::delete('/events/{event}', [DashboardController::class, 'destroyEvent'])->name('events.destroy');

        Route::post('/rules', [DashboardController::class, 'storeRule'])->name('rules.store');
        Route::delete('/rules/{rule}', [DashboardController::class, 'destroyRule'])->name('rules.destroy');

        Route::post('/partners', [DashboardController::class, 'storePartner'])->name('partners.store');
        Route::delete('/partners/{partner}', [DashboardController::class, 'destroyPartner'])->name('partners.destroy');

        Route::post('/sellers', [DashboardController::class, 'storeSeller'])->name('sellers.store');
        Route::delete('/sellers/{seller}', [DashboardController::class, 'destroySeller'])->name('sellers.destroy');
    });
});
