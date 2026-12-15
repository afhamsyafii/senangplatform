<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SecurityController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Middleware\IdentitySession;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('identity.limit:5,signup');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('identity.limit:20,login');
    Route::match(['get', 'post'], 'challenge', [AuthenticatedSessionController::class, 'challenge'])->middleware('identity.limit:15,challenge')->name('challenge');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('identity.limit:5,forgot')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->middleware('identity.limit:5,reset')->name('password.store');
});

Route::middleware(['auth', IdentitySession::class])->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'identity.limit:6,verify'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('identity.limit:6,resend')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store'])->middleware('identity.limit:5,confirm');

    Route::put('password', [PasswordController::class, 'update'])->middleware('identity.limit:5,password')->name('password.update');

    Route::middleware('verified')->group(function () {
        Route::get('security', [SecurityController::class, 'index'])->name('security');
        Route::delete('security/sessions/{reference}', [SecurityController::class, 'revoke'])->middleware('password.confirm')->name('sessions.revoke');
        Route::get('security/setup', [SecurityController::class, 'setup'])->middleware('password.confirm')->name('mfa.setup');
        Route::post('security/mfa/{action}', [SecurityController::class, 'change'])->whereIn('action', ['enrol', 'disable', 'regenerate'])->middleware('identity.limit:5,mfa')->name('mfa.change');
    });
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
