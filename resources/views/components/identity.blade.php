@props(['title','detail'=>'Manage your Senang Platform account.'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} · Senang Platform</title>
    @vite(['resources/css/site.css','resources/js/site.js'])
</head>
<body class="identity-page">
<a href="#main" class="skip">Skip to content</a>
<x-site.header/>
<main id="main" class="wrap account">
    <div class="intro navy">
        <svg aria-hidden="true" width="56" height="56" viewBox="0 0 56 56" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"><path d="M28 4 48 12V26Q48 42 28 52Q8 42 8 26V12Z"/><path d="m18 27 7 7 14-15"/></svg>
        <p class="kicker">Senang account</p>
        <h1>{{ $title }}</h1>
        <p>{{ $detail }}</p>
        @auth
        <nav aria-label="Account">
            <a href="{{ route('profile.edit') }}">Profile</a>
            @unless(auth()->user()->deletion_requested_at)
            <a href="{{ route('security') }}">Security &amp; sessions</a>
            @endunless
            <form method="post" action="{{ route('logout') }}">@csrf<button>Sign out</button></form>
        </nav>
        @endauth
    </div>
    <div class="panel">
        @if(session('via_recovery'))
            <p role="status">You signed in with a recovery code. To change your authenticator or replace recovery codes, you still need a fresh authenticator code. If you lost the device, contact support for private review.</p>
        @endif
        @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
        @foreach($errors->getBags() as $bag)
            @if($bag->any())<div role="alert"><ul>@foreach($bag->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
        @endforeach
        {{ $slot }}
    </div>
</main>
</body>
</html>
