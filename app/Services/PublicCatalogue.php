<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Solutions;
use App\Models\SolutionVideo;
use App\Support\Destination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class PublicCatalogue
{
    public const RESERVED = ['admin', 'hub', 'login', 'register', 'profile', 'dashboard', 'storage', 'assets', 'platforms', 'page'];

    public static function pages(): Builder
    {
        $query = Page::query()->where('is_active', true);
        $query->whereNull('deleted_at');

        return self::routable($query);
    }

    public static function products(): Builder
    {
        $query = Solutions::query()->where('solutions.status', 'active');
        $query->whereNotIn('solutions.slug', self::RESERVED);

        return self::routable($query);
    }

    private static function routable(Builder $query): Builder
    {
        // Stored slugs must represent one unambiguous URL segment.
        $column = $query->qualifyColumn('slug');
        $query->where($column, '!=', '');
        if ($query->getModel()->getConnection()->getDriverName() === 'sqlite') {
            $query->whereRaw("$column NOT GLOB '*[^a-zA-Z0-9_-]*'");
        } else {
            $query->whereRaw("$column NOT REGEXP '[^a-zA-Z0-9_-]'");
        }

        return $query;
    }

    public static function tutorials(): Builder
    {
        $query = SolutionVideo::query()->with(['category', 'solution:id,name,slug'])->where('status', 'active');
        $query
            ->whereIn('solution_id', self::products()->select('id'))
            ->orderBy('sort_order')->orderBy('id');

        return $query;
    }

    public static function playable(SolutionVideo $video): ?string
    {
        $url = Destination::video($video->getAttribute('video_type'), $video->getAttribute('video_url'));

        return $url && ($video->getAttribute('video_type') !== 'upload' || is_file(public_path($url))) ? $url : null;
    }

    public static function categories(): Collection
    {
        return self::products()->distinct()->orderBy('category')->pluck('category')->filter();
    }

    public static function url(string $name, array $parameters = []): string
    {
        return rtrim(config('app.url'), '/').route($name, $parameters, false);
    }
}
