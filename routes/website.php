<?php

use Illuminate\Support\Facades\Route;
use Pterodactyl\Http\Controllers\Website\WebsiteController;

$websiteDomain = trim((string) config('petro_obsidra.website.website_domain', ''));

if ($websiteDomain !== '') {
    Route::domain($websiteDomain)->middleware('web')->group(function () {
        Route::get('/', [WebsiteController::class, 'show'])->name('website.home');
        Route::get('/login', [WebsiteController::class, 'loginRedirect'])->name('website.login');
        Route::get('/register', [WebsiteController::class, 'registerRedirect'])->name('website.register');
        Route::get('/deploy/{slug}', [WebsiteController::class, 'deploy'])->name('website.deploy');
        Route::get('/{slug}', [WebsiteController::class, 'show'])
            ->where('slug', '^(?!api|auth|admin|store|daemon)[a-zA-Z0-9\-_]+$')
            ->name('website.page');
    });
}

// Single-host storefront preview & access (/store) — works on any domain or TryCloudflare URL
Route::prefix('/store')->middleware('web')->group(function () {
    Route::get('/', [WebsiteController::class, 'show'])->name('store.home');
    Route::get('/login', [WebsiteController::class, 'loginRedirect'])->name('store.login');
    Route::get('/register', [WebsiteController::class, 'registerRedirect'])->name('store.register');
    Route::get('/deploy/{slug}', [WebsiteController::class, 'deploy'])->name('store.deploy');
    Route::get('/{slug}', [WebsiteController::class, 'show'])
        ->where('slug', '^[a-zA-Z0-9\-_]+$')
        ->name('store.page');
});
