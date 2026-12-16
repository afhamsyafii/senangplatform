<?php

use App\Http\Middleware\IdentityBudget;
use App\Http\Middleware\WebBoundary;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        then: function (): void {
            Route::get('/up', static fn () => response()->json(['status' => 'ok']))->name('health');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(WebBoundary::class);
        $middleware->alias(['identity.limit' => IdentityBudget::class]);
        $middleware->redirectUsersTo('/profile');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Never send SQL bindings or exception messages from an identity request to logs.
        $exceptions->report(function (Throwable $error) {
            if (request()->is('hub', 'hub/*', 'login', 'register', 'challenge', 'forgot-password', 'reset-password*', 'confirm-password', 'password', 'profile*', 'security*', 'verify-email*', 'email/*', 'logout')) {
                logger()->error('Identity request failed', ['type' => get_class($error)]);

                return false;
            }
        });
        $exceptions->dontFlash(['g-recaptcha-response', 'token', '_token', 'code', 'recovery_code']);
        $exceptions->respond(WebBoundary::headers(...));
    })->create();
