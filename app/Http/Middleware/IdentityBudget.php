<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Identity\Attempts;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class IdentityBudget
{
    public function handle(Request $request, Closure $next, int $max, string $action): Response
    {
        if ($action === 'signup') {
            abort_unless(RegisteredUserController::enabled(), 404);
        }
        $subject = $request->user() ? 'account:'.$request->user()->id : 'origin:'.$request->ip();
        abort_unless(Attempts::reserve("$action:$subject", $max), 429);

        return $next($request);
    }
}
