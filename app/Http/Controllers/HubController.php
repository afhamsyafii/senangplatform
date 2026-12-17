<?php

namespace App\Http\Controllers;

use App\Services\Marketplace;
use App\Services\MemberPreferences;
use App\Services\PublicCatalogue;
use App\Services\Recommendations;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class HubController
{
    public function overview(Request $request): View
    {
        $member = $request->user();
        $preferences = MemberPreferences::read($member);
        $suggestions = Recommendations::forMember($member, 3);
        $list = Marketplace::catalogue($member);
        $favourites = (clone $list)->where('saved.favourite', true)->orderBy('solutions.id')->limit(3)->get();
        $saved = (clone $list)->where('saved.favourite', false)->orderBy('solutions.id')->limit(3)->get();
        $recent = Marketplace::recent($member)->limit(3)->get();
        $products = $list->whereNull('saved.saved_at')->whereNotIn('solutions.id', $recent->pluck('id')->merge($suggestions['items']->pluck('id')))->orderBy('solutions.id')->limit(3)->get();
        Marketplace::prepare([...$products, ...$saved, ...$recent, ...$favourites]);

        return view('hub.overview', compact('suggestions', 'preferences', 'products', 'favourites', 'saved', 'recent'));
    }

    public function discover(): View
    {
        $groups = PublicCatalogue::products()->selectRaw("CASE WHEN TRIM(category) = '' THEN '' ELSE category END AS category, count(*) AS total")->groupByRaw("CASE WHEN TRIM(category) = '' THEN '' ELSE category END")->orderBy('category')->paginate(12);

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
