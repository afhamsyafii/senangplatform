<x-site.layout :title="$product->name" :description="Str::limit($product->overview ?: $product->name.' — '.$product->category,155)" :parent="['platforms.index','Platforms']">
    <section class="wrap split">
        <div>
            <div class="identity"><x-site.mark :product="$product"/><span class="tag">{{ $product->category }}</span></div>
            <h1>{{ $product->name }}</h1>
            @if($product->overview)<p class="lead">{{ $product->overview }}</p>@endif
            @if(is_array($product->badges))
                @foreach($product->badges as $badge)@if(is_string($badge))<span class="tag">{{ $badge }}</span>@endif @endforeach
            @endif
            @if($videos->isNotEmpty())<p><a href="{{ route('solutions.videos',$product->slug) }}">{{ __('View Tutorials') }} →</a></p>@endif
        </div>
        <aside class="panel">
            <h2>{{ __('Access & accounts') }}</h2>
            <p>{{ __('This application operates independently. You may need an account with the provider. Senang Platform does not automatically sign you in.') }}</p>
            <x-site.access :product="$product"/>
        </aside>
    </section>
    @if($product->solution_content)
        <section class="wrap editorial compact">
            <h2>{{ __('Overview') }}</h2>
            {{ App\Support\EditorialHtml::render($product->solution_content) }}
        </section>
    @endif
    @if($product->features->isNotEmpty())
        <section class="wrap">
            <h2>{{ __('Key features') }}</h2>
            <div class="grid three">
                @foreach($product->features as $feature)
                    <article class="panel">
                        <h3>{{ $feature->feature_name }}</h3>
                        @if($feature->feature_description)<p>{{ $feature->feature_description }}</p>@endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    @if($product->pricingPlans->isNotEmpty())
        <x-site.pricing :product="$product"/>
    @else
        <div class="wrap compact"><a href="{{ route('contact') }}">{{ __('Contact us about pricing') }} →</a></div>
    @endif
    @if($videos->isNotEmpty())
        <section class="wrap">
            <div class="row"><h2>{{ __('Tutorials') }}</h2><a href="{{ route('solutions.videos',$product->slug) }}">{{ __('View all tutorials') }} →</a></div>
            <x-site.tutorials :videos="$videos"/>
        </section>
    @endif
    <section class="wrap">
        <div class="row">
            @if($related->isNotEmpty())<h2>{{ __('Related platforms') }}</h2>@endif
            <a href="{{ route('platforms.index') }}">← {{ __('Back to platforms') }}</a>
        </div>
        @if($related->isNotEmpty())<div class="grid">@foreach($related as $item)<x-site.card :product="$item"/>@endforeach</div>@endif
    </section>
</x-site.layout>
