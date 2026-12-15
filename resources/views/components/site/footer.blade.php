@inject('navigation', 'App\Services\PublicNavigation')
@php($social = $navigation->socialLinks($company))
<footer class="navy">
    <div class="wrap">
        <div class="grid">
            <div><a class="brand" href="{{ route('home') }}">Senang <span>Platform</span></a><p>{{ __('Digital tools for work, learning and community.') }}</p></div>
            <div>
                <strong>{{ __('Explore') }}</strong>
                @foreach($navigation::EXPLORE as $key=>$label)<a href="{{ route($key) }}">{{ __($label) }}</a>@endforeach
            </div>
            <div>
                <strong>{{ __('Resources') }}</strong>
                @foreach($navigation::RESOURCES as $key=>$label)<a href="{{ route($key) }}">{{ __($label) }}</a>@endforeach
                @foreach($navigation->footerLinks($social) as $url=>$label)
                    <a href="{{ $url }}" rel="noopener noreferrer">{{ $label }}</a>
                @endforeach
            </div>
            <div><strong>{{ __('Get in touch') }}</strong>
                <a href="{{ route('contact') }}">{{ __('Contact Us') }} →</a>
                @foreach(['email','phone','address'] as $key)@if($company->$key)<div>{{ $company->$key }}</div>@endif @endforeach
                @foreach($social as $url=>$label)<a href="{{ $url }}" rel="noopener noreferrer">{{ $label }}</a>@endforeach
            </div>
        </div>
        <small>© {{ now()->year }} Gold-Cheers Holding (M) Sdn. Bhd.</small>
    </div>
</footer>
