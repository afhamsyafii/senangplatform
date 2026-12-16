<?php

namespace App\Http\Middleware;

use App\Identity\Sessions;
use Closure;
use Illuminate\Http\Request;

final class IdentitySession
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! Sessions::valid($request, $user)) {
            Sessions::discard($request);

            return to_route('login');
        }
        Sessions::active($user)->where('reference', $request->session()->get('identity_ref'))->where('seen', '<', now()->timestamp)->update(['seen' => now()->timestamp]);
        if ($user->deletion_requested_at && ! $request->routeIs('profile.edit', 'deletion.cancel', 'logout', 'password.confirm*')) {
            abort(403);
        }

        return $next($request);
    }
}
