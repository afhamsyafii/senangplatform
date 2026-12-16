<x-hub.layout title="Applications">
    <a href="{{ route('hub.apps') }}">← Back to applications</a>
    <div class="tile-heading hub-heading"><x-site.mark :product="$product"/><div><h1>{{ $product->name }}</h1>{{ $product->category }}</div></div>
    <p class="subtitle">{{ $product->overview }}</p>
    <div class="surface editorial">
        <h2>Access &amp; accounts</h2>
        <p>This application operates independently. A separate account or subscription may be required. Senang does not automatically sign you in.</p>
        @unless(App\Support\Destination::product($product->slug,$product->solution_url))
            <strong>Website pending verification</strong>
        @endunless
        @if($product->solution_content)
            <h2 class="hub-heading">Overview</h2>
            {{ App\Support\EditorialHtml::render($product->solution_content) }}
        @endif
    </div>
    @if($product->features->isNotEmpty())
        <h2 class="hub-heading">Key features</h2>
        <div class="hub-grid">
            @foreach($product->features as $feature)
                <article class="surface"><h3>{{ $feature->feature_name }}</h3>{{ $feature->feature_description }}</article>
            @endforeach
        </div>
    @endif
    @if($product->pricingPlans->isNotEmpty())<x-site.pricing :product="$product"/>@endif
    @if($videos->isNotEmpty())
        <h2 class="hub-heading">Tutorials</h2>
        <ul>@foreach($videos as $video)<li>{{ $video->title }}</li>@endforeach</ul>
        <a href="{{ route('solutions.videos',$product->slug) }}">View published tutorials →</a>
    @endif
    @if($related->isNotEmpty())
        <h2 class="hub-heading">Related applications</h2>
        <x-hub.cards :products="$related"/>
    @endif
</x-hub.layout>
