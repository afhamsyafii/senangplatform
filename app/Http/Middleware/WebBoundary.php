<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class WebBoundary
{
    public function handle(Request $request, Closure $next): Response
    {
        $origin = config('app.url');
        $local = app()->environment('local', 'testing');
        $allowed = [parse_url($origin, PHP_URL_HOST)];
        if ($local) {
            $allowed = array_merge($allowed, ['localhost', '127.0.0.1', '[::1]']);
        }

        if (! in_array($request->getHost(), $allowed, true)) {
            return self::headers(response('Bad request', 400));
        }

        if (! $local && (! $request->isSecure() || ! str_starts_with($origin, 'https://')
            || blank(config('app.key')) || config('app.debug') || ! config('session.secure'))) {
            return self::headers(response('Service unavailable', 503));
        }

        return self::headers($next($request));
    }

    public static function headers(Response $response): Response
    {
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'");
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        return $response;
    }
}
