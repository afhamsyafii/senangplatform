<header class="mast navy">
    <div class="wrap row">
        <a class="brand" href="{{ route('home') }}">Senang <span>Platform</span></a>
        <button class="menu" hidden aria-expanded="false" aria-controls="primary">{{ __('Menu') }} ☰</button>
        <nav id="primary" aria-label="{{ __('Main') }}">
            @foreach(['home'=>'Home','platforms.index'=>'Explore Platforms','solutions'=>'Solutions','about'=>'About'] as $name=>$label)
                <a href="{{ route($name) }}" @if(request()->routeIs($name) || ($name==='platforms.index' && request()->routeIs('platforms.show'))) aria-current="page" @endif>{{ __($label) }}</a>
            @endforeach
            <details class="resources">
                <summary @class(['current'=>request()->routeIs('knowledge','faq','solutions.videos')])>{{ __('Resources') }}</summary>
                <div><a href="{{ route('knowledge') }}">{{ __('Knowledge Centre') }}</a><a href="{{ route('faq') }}">{{ __('FAQs') }}</a></div>
            </details>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>{{ __('Contact') }}</a>
        </nav>
        @php($signedIn = auth()->check() && \App\Identity\Sessions::valid(request(), auth()->user()))
        @php($hub = $signedIn && auth()->user()->hasVerifiedEmail() && !auth()->user()->deletion_requested_at)
        <a class="btn signin"  href="{{ $signedIn ? route($hub?'hub.overview':'profile.edit') : route('login') }}">{{ $signedIn ? __($hub?'Senang Hub':'Profile') : __('Sign in') }} <span aria-hidden="true"><x-site.arrow/></span></a>
    </div>
</header>
