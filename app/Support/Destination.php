<?php

namespace App\Support;

final class Destination
{
    private static function safeSyntax(?string $url): bool
    {
        // Restrict stored links to unambiguous ASCII. Do not decode and reinterpret.
        return $url !== null && strlen($url) <= 2048
            && preg_match('~\A[A-Za-z0-9_./:?#=&+\-]+\z~D', $url)
            && ! preg_match('~(?:^|/)\.{1,2}(?:/|[?#]|$)~', $url);
    }

    private static function external(?string $url): bool
    {
        return self::safeSyntax($url)
            && preg_match('~\Ahttps://[a-z0-9.-]+\.[a-z]{2,}(?:/.*)?\z~D', $url)
            && filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function link(?string $url): ?string
    {
        if (self::safeSyntax($url) && preg_match('~^(?:/(?!/)|#)~', $url)) {
            return $url;
        }

        return self::external($url) && in_array($url, config('platform.editorial_links'), true) ? $url : null;
    }

    public static function product(string $slug, ?string $url): ?string
    {
        $approved = config('platform.product_links')[$slug] ?? [];

        return self::external($url) && in_array($url, $approved, true) ? $url : null;
    }

    public static function image(?string $path): ?string
    {
        if (! $path || ! preg_match('~\A(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.(?:png|jpe?g|webp|gif|ico)\z~iD', $path)) {
            return null;
        }

        return '/storage/'.$path;
    }

    public static function video(string $type, string $value): ?string
    {
        if ($type === 'youtube' && preg_match('~\Ahttps://(?:(?:www\.)?youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})\z~D', $value, $match)) {
            return 'https://www.youtube-nocookie.com/embed/'.$match[1];
        }
        if ($type === 'vimeo' && preg_match('~\Ahttps://(?:www\.)?vimeo\.com/([0-9]{1,12})\z~D', $value, $match)) {
            return 'https://player.vimeo.com/video/'.$match[1];
        }
        if ($type === 'upload' && preg_match('~\A(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.(mp4|webm)\z~D', $value)) {
            return '/storage/'.$value;
        }

        return null;
    }

    public static function color(?string $value): string
    {
        return preg_match('/^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/iD', $value ?? '') ? $value : '#163fcc';
    }
}
