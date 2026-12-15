<x-site.layout title="Discover digital platforms" description="Explore software for business, education and community. Compare features and pricing and learn with Senang tutorials.">
    <section class="hero navy">
        <div class="wrap">
            <div>
                <p class="kicker">{{ __('Your connected digital ecosystem') }}</p>
                <h1>{{ __('One Platform.') }}<br><span>{{ __('Endless Possibilities.') }}</span></h1>
                <p class="lead">{{ __('Discover digital solutions designed to simplify how you work, manage and grow.') }}</p>
                <div class="actions">
                    <a class="btn" href="{{ route('platforms.index') }}">{{ __('Explore Platforms') }} →</a>
                    <a class="btn outline" href="#hub">{{ __('Discover Senang Hub') }}</a>
                </div>
            </div>
            <x-site.ecosystem/>
        </div>
    </section>
    <section class="wrap discovery">
        <div class="row">
            <h2>{{ __('Explore Our Platforms') }}</h2>
            <a href="{{ route('platforms.index') }}">{{ __('View all platforms') }} →</a>
        </div>
        @if($products->isEmpty())
            <div class="empty"><h3>{{ __('Application catalogue') }}</h3>{{ __('No platforms have been published yet.') }}</div>
        @else
            <div class="grid">@foreach($products as $product)<x-site.card :product="$product"/>@endforeach</div>
        @endif
    </section>
    @if($categories->isNotEmpty())
        <section class="tint"><div class="wrap split">
            <div><p class="kicker">{{ __('Business solutions') }}</p><h2>{{ __('Find tools for your work') }}</h2>
                <p>{{ __('Browse by category to compare products that serve a similar purpose.') }}</p>
                <a href="{{ route('solutions') }}">{{ __('Explore solutions') }} →</a>
            </div>
            <div class="topics">@foreach($categories as $category)
                <a href="{{ route('platforms.index',['category'=>$category]) }}">{{ $category }} <span><x-site.arrow/></span></a>
            @endforeach</div>
        </div></section>
    @endif
    <section class="wrap">
        <p class="kicker">{{ __('How it works') }}</p>
        <h2>{{ __('From a quick search to a closer look') }}</h2>
        <div class="grid three steps">
            <div><h3>{{ __('Browse as a guest') }}</h3>{{ __('Search by name or category without creating an account.') }}</div>
            <div><h3>{{ __('Compare your options') }}</h3>{{ __('Check features, published prices and tutorials on individual platform pages.') }}</div>
            <div><h3>{{ __('Visit the provider') }}</h3>{{ __('We link only to verified websites. Each provider manages its own sign-in and may require a separate account.') }}</div>
        </div>
    </section>
    <section id="hub" class="navy">
        <div class="wrap split">
            <div>
                <p class="kicker">Senang Hub</p>
                <h2>{{ __('Your digital workspace, simplified.') }}</h2>
                <p>{{ __('Coming in a future release.') }} {{ __('The planned personal dashboard will bring saved applications, recent visits and recommendations together.') }}</p>
                @if(\App\Http\Controllers\Auth\RegisteredUserController::enabled())
                <a href="{{ route('register') }}">Create a Senang account</a>
                @else
                <p>{{ __('Registration is closed. Existing members can manage their profile and account security. Single sign-on to external applications is unavailable.') }}</p>
                @endif
            </div>
            <figure class="workspace">
                <figcaption>{{ __('Coming in a future release — Concept preview.') }}</figcaption>
                <strong>{{ __('My Applications') }}</strong>
                <ul>
                    @foreach(['Saved applications'=>'M6 3h12v18l-6-4-6 4Z','Recommendations'=>'M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3Z','Recent access'=>'M12 3a9 9 0 1 0 .01 0M12 7v5l4 2'] as $label=>$path)
                        <li>
                            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
                            {{ __($label) }}
                        </li>
                    @endforeach
                </ul>
            </figure>
        </div>
    </section>
    <section class="wrap">
        <div class="row"><h2>{{ __('Learn with tutorials') }}</h2><a href="{{ route('knowledge') }}">{{ __('Knowledge Centre') }} →</a></div>
        @if($videos->isNotEmpty())<x-site.tutorials :videos="$videos"/>@else<p class="compact">{{ __('No tutorials are published yet.') }}</p>@endif
    </section>
    <section class="tint"><div class="wrap split">
        <div><h2>{{ __('Frequently asked questions') }}</h2><a href="{{ route('faq') }}">{{ __('View all FAQs') }} →</a></div>
        <x-site.questions :limit="4"/>
    </div></section>
    <section class="wrap row"><h2>{{ __('Your next digital solution starts here.') }}</h2>
        <div class="actions"><a class="btn" href="{{ route('platforms.index') }}">{{ __('Explore Platforms') }}</a><a href="{{ route('contact') }}">{{ __('Contact Us') }} →</a></div>
    </section>
</x-site.layout>
