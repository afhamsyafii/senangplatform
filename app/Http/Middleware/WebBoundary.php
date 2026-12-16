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

        $response = self::headers($next($request));
        $public = $request->routeIs('home', 'pages.show', 'solutions.videos', 'contact', 'contact.store', 'platforms.*', 'knowledge', 'solutions', 'faq', 'about');
        $policy = $response->headers->get('Content-Security-Policy');
        // Some browsers apply form-action to the final 303 destination too.
        if (app()->environment('testing') && config('platform.synthetic_launch') === true && $request->routeIs('hub.*')) {
            $policy = str_replace("form-action 'self';", "form-action 'self' https://launch.example.test/open;", $policy);
        }
        if ($public) {
            $policy .= ' https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/';
        } else {
            $response->headers->set('Cache-Control', 'private, no-store');
        }
        $response->headers->set('Content-Security-Policy', $policy);

        return $response;
    }

    public static function headers(Response $response): Response
    {
        if ($response->getStatusCode() >= 300) {
            $response->headers->set('Cache-Control', 'private, no-store');
        }
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; frame-src 'self' https://www.youtube-nocookie.com https://player.vimeo.com https://www.google.com https://recaptcha.google.com; script-src 'self'");
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if (! app()->isProduction() || request()->is('hub', 'hub/*')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
