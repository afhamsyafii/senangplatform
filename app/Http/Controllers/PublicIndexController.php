<?php

namespace App\Http\Controllers;

use App\Services\PublicCatalogue;
use Illuminate\Http\Response;

final class PublicIndexController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [];
        foreach (['home', 'platforms.index', 'solutions', 'about', 'knowledge', 'faq', 'contact'] as $name) {
            $urls[] = PublicCatalogue::url($name);
        }
        foreach (PublicCatalogue::products()->withCount(['videos' => fn ($q) => $q->where('status', 'active')])->get() as $product) {
            $urls[] = PublicCatalogue::url('platforms.show', [$product->slug]);
            if ($product->videos_count && preg_match('/^[a-z0-9-]+$/D', $product->slug)) {
                $urls[] = PublicCatalogue::url('solutions.videos', [$product->slug]);
            }
        }
        foreach (PublicCatalogue::pages()->pluck('slug') as $slug) {
            $urls[] = PublicCatalogue::url('pages.show', [$slug]);
        }

        return response()->view('frontend.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $directives = app()->isProduction() ? "Allow: /\nSitemap: ".PublicCatalogue::url('sitemap') : 'Disallow: /';

        return response("User-agent: *\n".$directives."\n")->header('Content-Type', 'text/plain');
    }
}
