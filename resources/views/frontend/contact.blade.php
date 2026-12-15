<x-site.layout title="Contact Us" description="Ask Gold-Cheers Holding about a platform, pricing or a catalogue listing.">
    @php
        $company = App\Models\CompanyDetail::firstOrNew();
        $captcha = config('services.recaptcha.site_key') && config('services.recaptcha.secret_key');
    @endphp
    <section class="wrap split">
        <div>
            <h1>{{ __('Contact Us') }}</h1>
            <p class="lead">{{ __('Ask about a platform, a pricing plan or a tutorial. Please leave passwords and sensitive information out of your message.') }}</p>
            <strong>Gold-Cheers Holding (M) Sdn. Bhd.</strong>
            @foreach(['email'=>'Email','phone'=>'Phone','address'=>'Address','operating_hour'=>'Opening hours'] as $key=>$label)
                @if($company->$key)<p>{{ __($label) }} · {{ $company->$key }}</p>@endif
            @endforeach
            @if(in_array($company->map_embed,config('platform.map_links'),true) && App\Support\Destination::link($company->map_embed))
                <a href="{{ $company->map_embed }}" rel="noopener noreferrer">{{ __('View map') }} <x-site.arrow/></a>
            @endif
        </div>
        <form action="{{ route('contact.store') }}" method="post" class="panel">
            @csrf
            <h2>{{ __('Send an enquiry') }}</h2>
            @foreach(['success','notice'] as $key)@if(session($key))<p role="status">{{ session($key) }}</p>@endif @endforeach
            @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
            @foreach(['full_name'=>['Your Name','text',150],'email'=>['Email','email',254],'phone'=>['Phone','tel',20],'subject'=>['Subject','text',200],'message'=>['Message','textarea',5000]] as $key=>[$label,$type,$max])
                <div>
                    <label for="{{ $key }}">{{ __($label) }}</label>
                    @if($type==='textarea')
                        <textarea required name="message" id="message" rows="5" maxlength="5000" aria-describedby="message-error">{{ is_string(old('message')) ? old('message') : '' }}</textarea>
                    @else
                        <input required name="{{ $key }}" id="{{ $key }}" type="{{ $type }}" maxlength="{{ $max }}" value="{{ is_string(old($key)) ? old($key) : '' }}" aria-describedby="{{ $key }}-error">
                    @endif
                    <small id="{{ $key }}-error">@error($key){{ $message }}@enderror</small>
                </div>
            @endforeach
            @if($captcha)
                <div class="g-recaptcha" data-size="compact" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            @else
                <p role="status">{{ __('Online enquiries are unavailable until verification is configured.') }}</p>
            @endif
            <button class="btn" @disabled(!$captcha)>{{ __('Send enquiry') }}</button>
        </form>
    </section>
</x-site.layout>
