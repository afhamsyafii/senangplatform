<footer class="navy">
    <div class="wrap">
        <div class="grid">
            <div><a class="brand" href="{{ route('home') }}">Senang <span>Platform</span></a><p>{{ __('Digital tools for work, learning and community.') }}</p></div>
            @foreach(['Explore'=>['platforms.index'=>'Explore Platforms','solutions'=>'Business Solutions','about'=>'About'],'Resources'=>['knowledge'=>'Knowledge Centre','faq'=>'FAQs','contact'=>'Contact Us']] as $label=>$links)
                <div><strong>{{ __($label) }}</strong>
                    @foreach($links as $key=>$value)<a href="{{ route($key) }}">{{ __($value) }}</a>@endforeach
                </div>
            @endforeach
            <div><strong>{{ __('Get in touch') }}</strong>
                <a href="{{ route('contact') }}">{{ __('Send an enquiry') }} →</a>
                @foreach(['email','phone','address'] as $key)@if($company->$key)<div>{{ $company->$key }}</div>@endif @endforeach
                @foreach(['facebook','instagram','youtube','tiktok'] as $key)
                    @if(str_starts_with($link = App\Support\Destination::link($company->$key) ?? '', 'https://'))
                        <a href="{{ $link }}" rel="noopener noreferrer">{{ ucfirst($key) }}</a>
                    @endif
                @endforeach
            </div>
            @foreach(app(App\Services\PublicNavigation::class)->groups() as $label=>$items)
                <div><strong>{{ $label }}</strong>
                    @foreach($items as [$text,$url])<a href="{{ $url }}" rel="noopener noreferrer">{{ $text }}</a>@endforeach
                </div>
            @endforeach
        </div>
        <small>© {{ now()->year }} Gold-Cheers Holding (M) Sdn. Bhd.</small>
    </div>
</footer>
