<?php

namespace App\Http\Controllers;

use App\Services\MemberPreferences;
use App\Services\PublicCatalogue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class HubController
{
    public function overview(Request $request): View
    {
        return view('hub.overview', ['preferences' => MemberPreferences::read($request->user()), 'products' => PublicCatalogue::products()->orderBy('id')->limit(3)->get()]);
    }

    public function discover(): View
    {
        $groups = PublicCatalogue::products()->select('category')->selectRaw('count(*) as total')->groupBy('category')->orderBy('category')->paginate(12);

        return view('hub.discover', compact('groups'));
    }

    public function preferences(Request $request): View
    {
        return view('hub.preferences', ['onboarding' => $request->routeIs('hub.onboarding'), 'preferences' => MemberPreferences::read($request->user()), 'options' => MemberPreferences::OPTIONS]);
    }

    public function write(Request $request): RedirectResponse
    {
        $skip = $request->routeIs('hub.skip');
        MemberPreferences::save($request, $skip);

        return to_route($request->routeIs('hub.update') ? 'hub.preferences' : 'hub.overview')->with('status', $skip ? __('Setup skipped. You can resume anytime.') : __('Preferences saved.'));
    }
}
