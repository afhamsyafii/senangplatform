@props(['title','description','parent'=>null,'filters'=>[]])
@php
    $canonical = App\Services\PublicCatalogue::url(request()->route()->getName(), Arr::only(request()->route()->parameters(), ['slug']) + $filters);
    $company = App\Models\CompanyDetail::firstOrNew();
    $fullTitle = $title.' | Senang Platform';
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if(!app()->isProduction() || array_diff_key($filters, ['page'=>true]))
        <meta name="robots" content="noindex,follow">
    @endif
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">
    @if(request()->routeIs('home'))
        @php($schema = ['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'Senang Platform','url'=>$canonical,'publisher'=>['@type'=>'Organization','name'=>'Gold-Cheers Holding (M) Sdn. Bhd.']])
        <script type="application/ld+json">@json($schema)</script>
    @endif
    @vite(['resources/css/site.css','resources/js/site.js'])
</head>
<body>
<a href="#main" class="skip">{{ __('Skip to content') }}</a>
<x-site.header/>
<main id="main" tabindex="-1">
    @unless(request()->routeIs('home'))
        <div class="wrap">
            <nav class="crumbs" aria-label="{{ __('Breadcrumb') }}">
                <a href="{{ route('home') }}">{{ __('Home') }}</a>
                @if($parent)<a href="{{ route($parent[0]) }}">{{ __($parent[1]) }}</a>@endif
                <span aria-current="page">{{ $title }}</span>
            </nav>
        </div>
    @endunless
    {{ $slot }}
</main>
<x-site.footer :company="$company"/>
<dialog id="tutorial" aria-label="{{ __('Tutorial player') }}">
    <form method="dialog"><button class="btn">{{ __('Close') }} ×</button></form>
    <div data-player></div>
</dialog>
</body>
</html>
