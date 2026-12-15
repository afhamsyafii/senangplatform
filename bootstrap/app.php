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
        $exceptions->dontFlash(['g-recaptcha-response', 'token', 'code', 'recovery_code']);
        $exceptions->respond(WebBoundary::headers(...));
    })->create();
