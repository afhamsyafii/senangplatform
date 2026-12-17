@props(['title'])
@php
    $user=auth()->user();
    $initials=Str::upper(collect(explode(' ',Str::squish($user->name)))->take(2)->map(fn($word)=>Str::substr($word,0,1))->join(''));
    $links=['Workspace'=>['hub.overview'=>'Overview','hub.apps'=>'All Applications','hub.library'=>'My Applications','hub.favourites'=>'Favourites','hub.recent'=>'Recently Accessed','hub.recommendations'=>'Recommendations','hub.discover'=>'Discover'],
        'Your account'=>['profile.edit'=>'Profile','hub.preferences'=>'Preferences','security'=>'Security','hub.settings'=>'Settings']];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} · Senang Hub</title>
    @vite(['resources/css/site.css','resources/css/hub.css','resources/js/hub.js'])
</head>
<body class="hub">
<a class="skip" href="#main">Skip to content</a>
<header class="hub-bar">
    <button type="button" class="drawer-toggle" aria-label="Workspace menu" aria-controls="hub-nav" aria-expanded="false"><x-hub.icon name="menu"/></button>
    <strong class="crumb">{{ $title }}</strong>
    @if(!request()->routeIs('hub.apps'))
    <form class="quick" role="search" action="{{ route('hub.apps') }}">
        <input type="search" aria-label="Search applications" name="q" maxlength="100" placeholder="Search applications">
        <button aria-label="Search"><x-hub.icon name="search"/></button>
    </form>
    @endif
    <details class="member">
        <summary><span class="sr-only">Account menu for </span><span class="avatar">{{ $initials }}</span> <span class="member-name">{{ $user->name }}</span><x-hub.icon name="down"/></summary>
        <div>
            <strong>{{ $user->name }}</strong>
            <a href="{{ route('profile.edit') }}">My profile</a>
            <a href="{{ route('hub.settings') }}">Account settings</a>
            <a href="{{ route('home') }}">Public website</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button>Sign out</button></form>
        </div>
    </details>
</header>
<nav id="hub-nav" aria-label="Member navigation">
    <button type="button" class="close-drawer">Close menu ×</button>
    <a class="hub-brand" href="{{ route('hub.overview') }}">Senang <span>Hub</span></a>
    @foreach($links as $section=>$group)
        <p>{{ __($section) }}</p>
        @foreach($group as $route=>$label)
            <a href="{{ route($route) }}" @if(request()->routeIs($route) || ($route==='hub.apps' && request()->routeIs('hub.detail'))) aria-current="page" @endif>
                <x-hub.icon :name="$route"/>{{ __($label) }}
            </a>
        @endforeach
    @endforeach
    <a class="back-site" href="{{ route('home') }}"><x-hub.icon name="exit"/>Senang Platform</a>
</nav>
<main id="main">
    @if(session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
    @if(session('via_recovery'))<p class="notice">You signed in with a recovery code. Changing your authenticator requires a fresh code from your device. Contact support for private review if you lost it.</p>@endif
    {{ $slot }}
</main>
</body>
</html>
