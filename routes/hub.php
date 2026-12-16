<?php

use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\HubController;
use App\Http\Middleware\IdentitySession;
use Illuminate\Support\Facades\Route;

Route::prefix('hub')->name('hub.')->middleware(['auth', IdentitySession::class, 'verified'])->group(function () {
    Route::get('/', [HubController::class, 'overview'])->name('overview');
    Route::get('apps', [DiscoveryController::class, 'index'])->name('apps');
    Route::get('apps/{slug}', [DiscoveryController::class, 'show'])->where('slug', '[a-zA-Z0-9_-]+')->name('detail');
    Route::get('discover', [HubController::class, 'discover'])->name('discover');
    Route::view('settings', 'hub.settings')->name('settings');
    Route::get('onboarding', [HubController::class, 'preferences'])->name('onboarding');
    Route::get('settings/preferences', [HubController::class, 'preferences'])->name('preferences');
    Route::middleware('identity.limit:12,preferences')->group(function () {
        Route::post('onboarding', [HubController::class, 'write'])->name('complete');
        Route::post('onboarding/skip', [HubController::class, 'write'])->name('skip');
        Route::patch('settings/preferences', [HubController::class, 'write'])->name('update');
    });
});
