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
        return Page::query()->where('is_active', true)->whereNull('deleted_at');
    }

    public static function products(): Builder
    {
        return Solutions::query()->where('status', 'active')->whereNotIn('slug', self::RESERVED);
    }

    public static function tutorials(): Builder
    {
        return SolutionVideo::query()->where('status', 'active')
            ->whereIn('solution_id', self::products()->select('id'))
            ->with(['category', 'solution:id,name,slug'])
            ->orderBy('sort_order')->orderBy('id');
    }

    public static function playable(SolutionVideo $video): ?string
    {
        $url = Destination::video($video->video_type, $video->video_url);

        return $url && ($video->video_type !== 'upload' || is_file(public_path($url))) ? $url : null;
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
