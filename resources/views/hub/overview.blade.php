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
    <div @class(['preview-groups', 'paired' => $favourites->count() === 1 && $saved->count() === 1])>
        @foreach(['favourites'=>['Favourites',$favourites], 'library'=>['My Applications',$saved]] as $page=>[$label,$items])
            @if($items->isNotEmpty())
                <section class="overview-collection">
                    <div class="row hub-heading">
                        <h2>{{ __($label) }}</h2>
                        <a href="{{ route('hub.'.$page) }}" aria-label="View all {{ $label }}">View all →</a>
                    </div>
                    <div class="preview-grid">
                        @foreach($items as $product)<x-hub.preview :product="$product"/>@endforeach
                    </div>
                </section>
            @endif
        @endforeach
    </div>
    @if($recent->isNotEmpty())
        <section class="overview-collection">
            <div class="row hub-heading">
                <h2>Recently Accessed</h2>
                <a href="{{ route('hub.recent') }}" aria-label="View all recent redirects">View all →</a>
            </div>
            <div class="surface activity-list">
                @foreach($recent as $product)<x-hub.preview :product="$product" recent/>@endforeach
            </div>
        </section>
    @endif
    @if($products->isNotEmpty() || ($saved->isEmpty() && $favourites->isEmpty() && $recent->isEmpty()))
        <section class="overview-collection">
            <div class="row hub-heading">
                <h2>Explore applications</h2>
                <a href="{{ route('hub.apps') }}" aria-label="View all applications">View all →</a>
            </div>
            <div class="preview-grid">
                @forelse($products as $product)
                    <x-hub.preview :product="$product"/>
                @empty
                    <p>No published applications yet.</p>
                @endforelse
            </div>
        </section>
    @endif
    {{-- Reserve this position for a future, separately authorised recommendation section. --}}
    <section class="surface safety">
        <div class="tile-heading"><x-hub.icon name="shield"/><div><h2>Account security</h2>Keep your account safe and secure.</div></div>
        <strong><span aria-hidden="true">✓</span> Email verified</strong>
        <div class="flex items-center gap-2"><x-hub.icon name="security"/> Two-step sign in <b>{{ auth()->user()->totp_secret?'On':'Off' }}</b></div>
        <a href="{{ route('security') }}">Manage security →</a>
    </section>
    <p class="future">Personalised recommendations are planned for future releases.</p>
</x-hub.layout>
