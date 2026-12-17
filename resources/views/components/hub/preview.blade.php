@props(['product', 'recent' => false])
<article @class(['preview', 'surface' => !$recent, 'activity' => $recent])>
    <div class="tile-heading">
        <x-site.mark :product="$product"/>
        <div>
            <h3>{{ $product->name }}</h3>
            @if($recent)
                @php($issued = \Carbon\Carbon::parse($product->latest, 'UTC')->timezone('Asia/Kuala_Lumpur'))
                <span>{{ __('Redirect issued') }} · <time datetime="{{ $issued->toAtomString() }}">{{ $issued->format('j M Y, H:i') }} MYT</time></span>
            @else
                <span>{{ filled($product->category) ? $product->category : __('Uncategorised') }}</span>
            @endif
        </div>
        @if($product->favourite)
            <span class="pin"><x-hub.icon name="hub.favourites"/><span class="sr-only">{{ __('Favourite') }}</span></span>
        @endif
    </div>
    @if($product->reasons)<p class="suggestion-reason">{{ $product->reasons[0] }}</p>@endif
    <div class="preview-actions">
        @unless($product->can_launch && !$recent)
            <span class="availability">{{ __($product->access_label) }}</span>
        @endunless
        <a href="{{ route('hub.detail', $product->slug) }}" aria-label="{{ __('View details for :name', ['name'=>$product->name]) }}">{{ __('View details') }} →</a>
        @if($product->can_launch)
            <x-hub.launch :product="$product"/>
        @endif
    </div>
</article>
