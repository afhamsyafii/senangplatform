@props(['product'])
<section class="tint" data-billing>
    <div class="wrap">
        <div class="row">
            <h2>{{ __('Pricing plans') }}</h2>
            <div role="group" aria-label="{{ __('Billing period') }}" hidden>
                <button value="monthly">{{ __('Monthly') }}</button>
                <button value="yearly">{{ __('Yearly') }}</button>
            </div>
        </div>
        <div class="grid three">
            @foreach($product->pricingPlans as $plan)
                <article class="panel">
                    <h3>{{ $plan->plan_name }}</h3>
                    @foreach(['monthly'=>'month','yearly'=>'year'] as $period=>$label)
                        @php($price = $plan->{$period.'_price'})
                        <div data-period="{{ $period }}">
                            @if($price !== null)
                                <strong class="price-value">RM {{ number_format($price,2) }}</strong> / {{ __($label) }}
                            @else
                                {{ __('Contact us for :period pricing',['period'=>__($period)]) }}
                            @endif
                        </div>
                    @endforeach
                    @if(is_array($plan->features) && $plan->features)
                        <ul>@foreach($plan->features as $feature)@if(is_string($feature))<li>{{ $feature }}</li>@endif @endforeach</ul>
                    @endif
                    @if(!request()->routeIs('hub.*') && $url = App\Support\Destination::product($product->slug,$plan->cta_url))
                        <a href="{{ $url }}" rel="noopener noreferrer">{{ $plan->cta_text ?: __('Visit Website') }} <x-site.arrow/></a>
                    @else
                        <a href="{{ route('contact') }}">{{ __('Request information') }} →</a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
