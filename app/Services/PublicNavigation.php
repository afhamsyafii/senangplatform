<?php

namespace App\Services;

use App\Models\Menu;
use App\Support\Destination;

final class PublicNavigation
{
    // Only expose legacy links that still resolve to published content or reviewed destinations.
    public function groups(): array
    {
        $groups = [];
        $menus = Menu::query()
            ->with(['items' => fn ($items) => $items->where('visibility', true)->orderBy('sort_order')]);
        $menus->where('visibility', true)->orderBy('sort_order');
        $menus = $menus->get();
        if ($menus->isEmpty()) {
            return [];
        }

        $pages = PublicCatalogue::pages()->pluck('slug', 'id');
        $paths = collect(['home', 'platforms.index', 'solutions', 'knowledge', 'about', 'faq', 'contact', 'login'])
            ->map(fn ($name) => route($name, [], false))->merge($pages->map(fn ($slug) => route('pages.show', $slug, false))->values());
        foreach ($menus as $menu) {
            $items = $menu->getRelation('items')->keyBy('id');
            foreach ($items as $item) {
                $parent = $item;
                $seen = [];
                while ($parent->parent_id) {
                    if (isset($seen[$parent->id]) || ! $items->has($parent->parent_id)) {
                        continue 2;
                    }
                    $seen[$parent->id] = true;
                    $parent = $items[$parent->parent_id];
                }
                $url = $item->page_id
                    ? (isset($pages[$item->page_id]) ? route('pages.show', $pages[$item->page_id], false) : null)
                    : Destination::link($item->url);
                if ($url && ($paths->containsStrict($url) || str_starts_with($url, 'https://'))) {
                    $groups[$menu->getAttribute('menu_name')][] = [$item->item_name, $url];
                }
            }
        }

        return $groups;
    }
}
