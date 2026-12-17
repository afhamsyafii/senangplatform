<?php

use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\HubController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\RecommendationController;
use App\Http\Middleware\IdentitySession;
use Illuminate\Support\Facades\Route;

Route::prefix('hub')->name('hub.')->middleware(['auth', IdentitySession::class, 'verified'])->group(function () {
    Route::get('recommendations', [RecommendationController::class, 'index'])->name('recommendations');
    Route::controller(RecommendationController::class)->middleware('identity.limit:30,recommendations')->group(function () {
        Route::put('recommendations/{application}/dismissed', 'change')->where('application', '[1-9][0-9]{0,17}')->name('dismiss');
        Route::delete('recommendations/{application}/dismissed', 'change')->where('application', '[1-9][0-9]{0,17}')->name('restore');
        Route::delete('recommendations/dismissed', 'change')->name('restoreAll');
        Route::put('settings/recommendations', 'change')->name('personalisation');
    });
    Route::controller(MarketplaceController::class)->group(function () {
        Route::get('my-apps', 'library')->name('library');
        Route::get('favourites', 'library')->name('favourites');
        Route::get('recent', 'recent')->name('recent');
        Route::delete('recent', 'clear')->middleware('identity.limit:6,history')->name('clear');
        Route::prefix('apps/{application}')->where(['application' => '[1-9][0-9]{0,17}'])->group(function () {
            Route::middleware('identity.limit:40,library')->group(function () {
                Route::put('saved', 'change')->name('save');
                Route::delete('saved', 'change')->name('remove');
                Route::put('favourite', 'change')->name('favourite');
                Route::delete('favourite', 'change')->name('unfavourite');
            });
            Route::post('launch', 'launch')->middleware('identity.limit:12,launch')->name('launch');
        });
    });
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
