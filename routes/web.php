<?php

use App\Http\Controllers\CompanyDetailController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PricingPlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicIndexController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\SolutionFeatureController;
use App\Http\Controllers\SolutionVideoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoCategoryController;
use App\Http\Middleware\IdentitySession;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::view('/contact-us', 'frontend.contact')->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/platforms', [DiscoveryController::class, 'index'])->name('platforms.index');
Route::get('/platforms/{slug}', [DiscoveryController::class, 'show'])->name('platforms.show');
Route::get('/solutions', [DiscoveryController::class, 'solutions'])->name('solutions');
Route::get('/knowledge-centre', [DiscoveryController::class, 'knowledge'])->name('knowledge');
Route::view('/about', 'frontend.about')->name('about');
Route::view('/faq', 'frontend.faq')->name('faq');
Route::get('/contact', fn () => to_route('contact', [], 301))->name('contact.alias');
Route::get('/sitemap.xml', [PublicIndexController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicIndexController::class, 'robots'])->name('robots');
Route::get('/{slug}/videos', [DiscoveryController::class, 'videos'])->where('slug', '(?!admin/|hub/|login/|register/|dashboard/|profile/|storage/|assets/)[a-zA-Z0-9_-]+')->name('solutions.videos');

Route::middleware(['auth', IdentitySession::class])->group(function () {
    Route::get('/dashboard', fn () => to_route(request()->user()->hasVerifiedEmail() ? 'hub.overview' : 'profile.edit'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->middleware('identity.limit:6,profile')->name('profile.update');
    Route::post('/profile/deletion', [ProfileController::class, 'deletion'])->middleware('identity.limit:5,delete')->name('deletion.request');
    Route::delete('/profile/deletion', [ProfileController::class, 'deletion'])->middleware('identity.limit:5,cancel')->name('deletion.cancel');
    Route::get('/profile/email/{id}/{token}', [ProfileController::class, 'confirmation'])->middleware(['signed', 'identity.limit:10,email-view'])->name('email.replace');
    Route::post('/profile/email/{id}/{token}', [ProfileController::class, 'replace'])->middleware(['signed', 'identity.limit:6,email'])->name('email.commit');
});

Route::middleware(['auth', IdentitySession::class, 'can:access-admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('/admin/solutions', SolutionController::class);

    Route::resource('admin/users', UserController::class);

    Route::get('/admin/solutions/{solution}/feature', [SolutionFeatureController::class, 'index'])->name('feature.index');
    Route::post('/admin/solutions/{solution}/feature', [SolutionFeatureController::class, 'store'])->name('feature.store');
    Route::put('/admin/solutions/{solution}/feature/{solutionFeature}', [SolutionFeatureController::class, 'update'])->name('feature.update');
    Route::delete('/admin/solutions/{solution}/feature/{solutionFeature}', [SolutionFeatureController::class, 'destroy'])->name('feature.destroy');

    Route::get('/admin/solutions/{solution}/pricing', [PricingPlanController::class, 'index'])->name('pricing.index');
    Route::post('/admin/solutions/{solution}/pricing', [PricingPlanController::class, 'store'])->name('pricing.store');
    Route::put('/admin/solutions/{solution}/pricing/{plan}', [PricingPlanController::class, 'update'])->name('pricing.update');
    Route::delete('/admin/solutions/{solution}/pricing/{plan}', [PricingPlanController::class, 'destroy'])->name('pricing.destroy');

    Route::get('/admin/solutions/{id}/videos', [SolutionVideoController::class, 'index'])->name('videos.index');
    Route::post('/admin/solutions/{id}/videos', [SolutionVideoController::class, 'store'])->name('videos.store');
    Route::put('/admin/videos/{video}', [SolutionVideoController::class, 'update'])->name('videos.update');
    Route::delete('/admin/videos/{video}', [SolutionVideoController::class, 'destroy'])->name('videos.destroy');

    Route::get('admin/company-setting', [CompanyDetailController::class, 'index'])->name('company_setting.index');
    Route::post('admin/company-setting', [CompanyDetailController::class, 'update'])->name('company_setting.update');

    Route::resource('admin/pages', PageController::class)->names(['show' => 'admin.pages.show']);

    Route::resource('admin/menus', MenuController::class);

    Route::resource('admin/video-category', VideoCategoryController::class);

    Route::get('admin/menus/{menu}/items', [MenuItemController::class, 'index'])->name('menu.items.index');
    Route::get('admin/menus/{menu}/items/create', [MenuItemController::class, 'create'])->name('menu.items.create');
    Route::post('admin/menu-items', [MenuItemController::class, 'store'])->name('menu.items.store');
    Route::get('admin/menu-items/{menuItem}/edit', [MenuItemController::class, 'edit'])->name('menu.items.edit');
    Route::put('admin/menu-items/{menuItem}', [MenuItemController::class, 'update'])->name('menu.items.update');
    Route::delete('admin/menu-items/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu.items.destroy');

    Route::get('admin/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
    Route::get('admin/contacts/{id}', [ContactController::class, 'show'])->name('admin.contacts.show');
    Route::delete('admin/contacts/{id}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');

    Route::get('admin/profile', fn () => to_route('profile.edit'))->name('admin.profile');
});

require __DIR__.'/auth.php';
require __DIR__.'/hub.php';
