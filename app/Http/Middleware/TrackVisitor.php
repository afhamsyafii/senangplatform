<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visit;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location;
use Carbon\Carbon;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        // Only track GET requests, ignore admin pages
        if ($request->isMethod('GET') && !$request->is('admin/*')) {
            $agent = new Agent();


            $sessionId = session()->getId();
            $today = Carbon::today();
            $location = Location::get($request->ip());

            Visit::firstOrCreate(
                [
                    'session_id' => $sessionId,
                    'visit_date' => $today
                ],
                [
                    'ip_address' => $request->ip(),
                    'url' => $request->fullUrl(),
                    'user_agent' => $request->userAgent(),
                    'device' => $agent->device(),
                    'browser' => $agent->browser(),
                    'session_id' => $sessionId,
                    'visit_date' => $today,
                    'country' => $location->countryName ?? null,
                    'city' => $location->cityName ?? null,
                ]
            );
        }

        return $next($request);
    }
}