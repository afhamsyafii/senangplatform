@props(['product'])
<article class="panel product">
    <div class="identity">
        <x-site.mark :product="$product"/>
        <div><h3>{{ $product->name }}</h3><span class="tag">{{ $product->category }}</span></div>
    </div>
    @if($product->overview)<p>{{ Str::limit($product->overview, 132) }}</p>@endif
    <small>{{ App\Support\Destination::product($product->slug,$product->solution_url) ? __('Independent website') : __('Website pending verification') }}</small>
    <a href="{{ route('platforms.show',$product->slug) }}" aria-label="{{ __('View Platform') }} — {{ $product->name }}">{{ __('View Platform') }} →</a>
</article>
