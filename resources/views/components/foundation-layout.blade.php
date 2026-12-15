@props(['title'])
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('platform.name') }}</title>
    @vite('resources/css/foundation.css')
    {{ $assets ?? '' }}
</head>
<body class="foundation">
    <a class="skip" href="#content">{{ __('Skip to content') }}</a>
    <header class="shell bar">
        <a class="brand" href="{{ route('home') }}">{{ config('platform.name') }}</a>
        @auth
            <form method="post" action="{{ route('logout') }}">@csrf<button class="action">{{ __('Log out') }}</button></form>
        @else
            <a class="action" href="{{ route('login') }}">{{ __('Sign in') }}</a>
        @endauth
    </header>
    <main id="content" tabindex="-1" class="shell">{{ $slot }}</main>
    <footer class="shell bar">© {{ now()->year }} {{ config('platform.name') }}</footer>
</body>
</html>
