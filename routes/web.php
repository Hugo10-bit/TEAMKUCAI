<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\WorldController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/sitemap.xml', function () {
    $url = rtrim(url('/'), '/');
    $lastmod = now()->toAtomString();
    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{$url}/</loc>
        <lastmod>{$lastmod}</lastmod>
        <changefreq>hourly</changefreq>
        <priority>1.0</priority>
    </url>
</urlset>
XML;

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

// Public Live World API
Route::get('/api/world', [WorldController::class, 'show'])->name('api.world');
Route::get('/api/world/name', [WorldController::class, 'name'])->name('api.world.name');
Route::post('/api/world/update', [WorldController::class, 'update'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('api.world.update');

// Member Chat Drawer (Private & Public)
Route::prefix('chat')->name('chat.')->group(function () {
    Route::get('/status', [ChatController::class, 'status'])->name('status');
    Route::post('/register', [ChatController::class, 'register'])->name('register');
    Route::post('/login', [ChatController::class, 'login'])->name('login');
    Route::post('/logout', [ChatController::class, 'logout'])->name('logout');
    Route::get('/messages', [ChatController::class, 'messages'])->name('messages');
    Route::post('/messages', [ChatController::class, 'sendMessage'])->name('messages.send');
});

// Admin Authentication & Dashboard (protected with role check + session timeout + no-cache)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.secure')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/world', [DashboardController::class, 'updateWorld'])->name('world.update');
        Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

        Route::post('/events', [DashboardController::class, 'storeEvent'])->name('events.store');
        Route::delete('/events/{event}', [DashboardController::class, 'destroyEvent'])->name('events.destroy');

        Route::post('/rules', [DashboardController::class, 'storeRule'])->name('rules.store');
        Route::delete('/rules/{rule}', [DashboardController::class, 'destroyRule'])->name('rules.destroy');
    });
});
