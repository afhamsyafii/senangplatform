<x-hub.layout title="Overview">
    <h1>Welcome back, {{ auth()->user()->name }}</h1>
    <p class="subtitle">Explore applications and manage your Senang account.</p>
    @unless(isset($preferences['completed_at']))
    <section class="setup">
        <h2>Make this workspace yours</h2>
        <p>Tell us a little about your interests. You can change them anytime.</p>
        <div class="actions">
            <a class="btn" href="{{ route('hub.onboarding') }}">{{ isset($preferences['skipped_at'])?'Resume setup':'Set preferences' }} →</a>
            @unless(isset($preferences['skipped_at']))
                <form method="post" action="{{ route('hub.skip') }}">@csrf<button>Skip for now</button></form>
            @endunless
        </div>
        <div aria-hidden="true" class="layers"><i></i><i></i><i></i></div>
    </section>
    @endunless
    @foreach(['favourites'=>['Favourites',$favourites],'library'=>['My Applications',$saved],'recent'=>['Recently Accessed',$recent]] as $page=>[$label,$items])
        @if($items->isNotEmpty())
            <div class="row hub-heading"><h2>{{ $label }}</h2><a href="{{ route('hub.'.$page) }}">View all →</a></div>
            <x-hub.cards :products="$items"/>
        @endif
    @endforeach
    @if($products->isNotEmpty() || ($saved->isEmpty() && $favourites->isEmpty() && $recent->isEmpty()))
    <div class="row hub-heading"><h2>Explore applications</h2><a href="{{ route('hub.apps') }}">View all →</a></div>
    <x-hub.cards :products="$products"/>
    @endif
    <section class="surface safety">
        <div class="tile-heading"><x-hub.icon name="shield"/><div><h2>Account security</h2>Keep your account safe and secure.</div></div>
        <strong><span aria-hidden="true">✓</span> Email verified</strong>
        <div class="flex items-center gap-2"><x-hub.icon name="security"/> Two-step sign in <b>{{ auth()->user()->totp_secret?'On':'Off' }}</b></div>
        <a href="{{ route('security') }}">Manage security →</a>
    </section>
    <p class="future">Personalised recommendations are planned for future releases.</p>
</x-hub.layout>
