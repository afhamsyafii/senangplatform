@props(['products'])
@if($products->isEmpty())
    <div class="empty"><h2>No published applications</h2><p>Applications will appear here when catalogue entries are published.</p></div>
@else
<div class="hub-grid">
@foreach($products as $product)
    <article class="surface app-tile">
        <div class="tile-heading">
            <x-site.mark :product="$product"/>
            <div><h3>{{ $product->name }}</h3>{{ filled($product->category)?$product->category:'Uncategorised' }}</div>
        </div>
        @if($product->reasons)
            <p class="suggestion-reason">{{ implode(' ', $product->reasons) }}</p>
        @endif
        <p>{{ Str::limit($product->overview ?: strip_tags(App\Support\EditorialHtml::render($product->solution_content ?? '')->toHtml()),125) }}</p>
        @if($product->latest)
            <strong>Redirect issued · {{ \Carbon\Carbon::parse($product->latest,'UTC')->timezone('Asia/Kuala_Lumpur')->format('j M Y, H:i') }} MYT</strong>
        @endif
        <x-hub.actions :product="$product"/>
        @if($product->reasons)
            <form method="post" action="{{ route('hub.dismiss',$product->id) }}">
                @csrf @method('PUT')
                <button class="dismiss-action" aria-label="{{ __('Dismiss :name',['name'=>$product->name]) }}">{{ __('Dismiss') }}</button>
            </form>
        @endif
        <a href="{{ route('hub.detail',$product->slug) }}" aria-label="View details for {{ $product->name }}">View details <span aria-hidden="true">→</span></a>
    </article>
@endforeach
</div>
@endif
