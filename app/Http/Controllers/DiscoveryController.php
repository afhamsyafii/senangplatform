<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiscoveryRequest;
use App\Models\VideoCategory;
use App\Services\PublicCatalogue;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Response;

final class DiscoveryController extends Controller
{
    private function search(Builder $query, array $columns, ?string $term): void
    {
        if (filled($term)) {
            // INSTR treats wildcard characters literally on all three supported engines.
            $query->where(function (Builder $group) use ($columns, $term) {
                foreach ($columns as $column) {
                    $group->orWhereRaw("instr(lower($column),lower(?)) > 0", [$term]);
                }
            });
        }
    }

    public function index(DiscoveryRequest $request): View|Response
    {
        $filters = $request->filters();
        try {
            $categories = PublicCatalogue::categories();
            $query = PublicCatalogue::products();
            $this->search($query, $request->routeIs('hub.apps') ? ['name', 'overview', 'category', 'solution_content'] : ['name', 'overview', 'category'], $filters['q'] ?? null);
            if (isset($filters['category'])) {
                $query->where('category', $filters['category']);
            }
            if (isset($filters['sort'])) {
                $query->orderBy('name', $filters['sort'] === 'za' ? 'desc' : 'asc');
            }
            $products = $query->orderBy('id')->paginate(12)->appends($filters);
        } catch (QueryException $exception) {
            report($exception);

            return response()->view('frontend.unavailable', [], 503);
        }

        return view($request->routeIs('hub.apps') ? 'hub.apps' : 'frontend.directory', compact('filters', 'categories', 'products'));
    }

    public function show(string $slug): View
    {
        $product = PublicCatalogue::products()->where('slug', $slug)->with([
            'features' => fn ($q) => $q->where('status', 'active')->orderBy('sort_order')->orderBy('id'),
            'pricingPlans' => fn ($q) => $q->where('status', 'active')->orderBy('id'),
        ])->firstOrFail();
        $videos = PublicCatalogue::tutorials()->where('solution_id', $product->getAttribute('id'))->limit(3)->get();
        $related = PublicCatalogue::products()->where('category', $product->getAttribute('category'))->whereKeyNot($product->getAttribute('id'))->orderBy('id')->limit(4)->get();

        return view(request()->routeIs('hub.detail') ? 'hub.detail' : 'frontend.detail', compact('product', 'videos', 'related'));
    }

    public function solutions(): View
    {
        return view('frontend.solutions', ['groups' => PublicCatalogue::products()->orderBy('category')->orderBy('id')->get()->groupBy('category')]);
    }

    public function knowledge(DiscoveryRequest $request): View
    {
        $filters = $request->filters();
        $query = PublicCatalogue::tutorials();
        $this->search($query, ['title', 'description'], $filters['q'] ?? null);
        if (isset($filters['platform'])) {
            $query->whereHas('solution', fn (Builder $q) => $q->where('slug', $filters['platform']));
        }
        if (isset($filters['topic'])) {
            $query->where('category_id', $filters['topic']);
        }
        $videos = $query->paginate(12)->appends($filters);
        $published = PublicCatalogue::tutorials()->reorder();
        $platforms = PublicCatalogue::products()->whereIn('id', (clone $published)->select('solution_id'))->orderBy('name')->pluck('name', 'slug');
        $topics = VideoCategory::query()->whereIn('id', $published->select('category_id'))->orderBy('name')->pluck('name', 'id');

        return view('frontend.knowledge', compact('filters', 'platforms', 'topics', 'videos'));
    }

    public function videos(string $slug): View
    {
        $product = PublicCatalogue::products()->where('slug', $slug)->firstOrFail();
        $videos = PublicCatalogue::tutorials()->where('solution_id', $product->getAttribute('id'))->get();

        return view('frontend.videos', compact('product', 'videos'));
    }
}
