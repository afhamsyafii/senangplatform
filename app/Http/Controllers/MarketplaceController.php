<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiscoveryRequest;
use App\Services\Marketplace;
use App\Services\PublicCatalogue;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final class MarketplaceController
{
    public function library(DiscoveryRequest $request): View
    {
        $member = $request->user();
        $filters = $request->filters();
        $stars = $request->routeIs('hub.favourites');
        $query = Marketplace::catalogue($member)->whereNotNull('saved.saved_at');
        if ($stars) {
            $query->where('saved.favourite', true);
        }
        $categories = (clone $query)->reorder()->select('solutions.category')->distinct()->orderBy('solutions.category')->pluck('solutions.category')->filter();
        if (isset($filters['category'])) {
            $query->where('solutions.category', $filters['category']);
        }
        if (isset($filters['sort'])) {
            $query->orderBy('solutions.name', $filters['sort'] === 'az' ? 'asc' : 'desc');
        }
        $products = $query->orderBy('solutions.id')->paginate(12)->appends($filters);
        Marketplace::prepare($products->items());
        $unavailable = $stars ? null : DB::table('user_applications')->where('user_id', $member->id)->whereNotIn('solution_id', PublicCatalogue::products()->select('id'))->orderBy('solution_id')->paginate(12, ['solution_id'], 'removed_page');

        return view('hub.library', compact('stars', 'products', 'filters', 'categories', 'unavailable'));
    }

    public function recent(Request $request): View
    {
        $products = Marketplace::recent($request->user())->paginate(12);
        Marketplace::prepare($products->items());

        return view('hub.recent', compact('products'));
    }

    public function change(Request $request, int $application): RedirectResponse
    {
        abort_if($request->except(['_token', '_method', 'from', 'slug']) !== [], 422);
        Marketplace::change($request, $application);
        $from = $request->input('from');
        $route = in_array($from, ['hub.library', 'hub.favourites', 'hub.recent', 'hub.overview', 'hub.recommendations', 'hub.apps'], true) ? $from : 'hub.apps';
        if ($from === 'hub.detail' && is_string($request->input('slug')) && PublicCatalogue::products()->whereKey($application)->where('slug', $request->input('slug'))->exists()) {
            return to_route('hub.detail', $request->input('slug'));
        }

        return to_route($route)->with('status', match ($request->route()->getName()) {
            'hub.save' => 'Application saved.','hub.remove' => 'Application removed.','hub.favourite' => 'Saved to favourites.',default => 'Removed from favourites.'
        });
    }

    public function clear(Request $request): RedirectResponse
    {
        abort_if($request->except(['_token', '_method', 'confirm']) !== [], 422);
        $request->validate(['confirm' => 'accepted']);
        Marketplace::clear($request);

        return to_route('hub.recent')->with('status', 'Recent history cleared.');
    }

    public function launch(Request $request, int $application): Response
    {
        $version = $request->input('version');
        if ($request->query->count() || $request->except(['_token', 'version']) !== []
            || (! is_int($version) && ! is_string($version))
            || ! preg_match('/^[1-9][0-9]{0,17}$/D', (string) $version)) {
            return response('Invalid launch request', 422);
        }
        try {
            $url = Marketplace::launch($request, $application, (int) $version);
        } catch (QueryException $failure) {
            report($failure);

            return response('Launch unavailable', 503);
        }
        if ($url === null) {
            return response('Launch unavailable', 403);
        }

        return redirect()->away($url, 303);
    }
}
