<?php

namespace App\Services;

use App\Models\CompanyDetail;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Support\Destination;
use Illuminate\Support\Collection;

final class PublicNavigation
{
    public const EXPLORE = ['platforms.index' => 'Explore Platforms', 'solutions' => 'Business Solutions', 'about' => 'About'];

    public const RESOURCES = ['knowledge' => 'Knowledge Centre', 'faq' => 'FAQs'];

    public function socialLinks(CompanyDetail $company): array
    {
        $links = [];
        foreach (['facebook', 'instagram', 'youtube', 'tiktok'] as $channel) {
            $url = Destination::link($company->getAttribute($channel));
            if ($url && str_starts_with($url, 'https://')) {
                $links[$url] ??= ucfirst($channel);
            }
        }

        return $links;
    }

    /** Fold eligible legacy footer entries into Resources, keyed by destination. */
    public function footerLinks(array $social): array
    {
        $menus = Menu::query()->with(['items' => fn ($items) => $items->where('visibility', true)->orderBy('sort_order')->orderBy('id')]);
        $menus->where('visibility', true)->where('location_name', 'footer')->orderBy('sort_order')->orderBy('id');
        $menus = $menus->get();
        if ($menus->isEmpty()) {
            return [];
        }

        $standard = self::EXPLORE + self::RESOURCES + ['home' => 'Home', 'contact' => 'Contact Us', 'contact.alias' => 'Contact'];
        $seen = $social;
        foreach ($standard as $name => $label) {
            $seen[route($name, [], false)] = __($label);
        }

        $pages = PublicCatalogue::pages()->pluck('slug', 'id')->map(fn ($slug) => route('pages.show', $slug, false));
        $allowed = array_fill_keys([...$pages->values(), route('login', [], false)], true);
        $labels = array_fill_keys(array_map('mb_strtolower', $seen), true);
        $links = [];
        foreach ($menus as $menu) {
            $items = $menu->getRelation('items')->keyBy('id');
            foreach ($items as $item) {
                if (! $this->visibleChain($item, $items)) {
                    continue;
                }

                // A missing or unpublished page must never fall back to a stored URL.
                $url = $item->page_id ? $pages->get($item->page_id) : Destination::link($item->url);
                if (! $url) {
                    continue;
                }
                if (! str_starts_with($url, 'https://')) {
                    $url = rtrim($url, '/');
                    if (! isset($allowed[$url])) {
                        continue;
                    }
                }
                $label = trim($item->item_name);
                if (isset($seen[$url]) || $label === '') {
                    continue;
                }
                if (isset($labels[mb_strtolower($label)])) {
                    $context = $item->parent_id ? $items[$item->parent_id]->item_name : $menu->getAttribute('menu_name');
                    $label = __(':label — :context', ['label' => $label, 'context' => $context]);
                    if (isset($labels[mb_strtolower($label)])) {
                        $label .= ' ('.$url.')';
                    }
                }
                $labels[mb_strtolower($label)] = true;
                $seen[$url] = true;
                $links[$url] = $label;
            }
        }

        return $links;
    }

    private function visibleChain(MenuItem $item, Collection $items): bool
    {
        $visited = [];
        while ($parent = $item->getAttribute('parent_id')) {
            if (isset($visited[$parent]) || ! $items->has($parent)) {
                return false;
            }
            $visited[$parent] = true;
            $item = $items[$parent];
        }

        return true;
    }
}
