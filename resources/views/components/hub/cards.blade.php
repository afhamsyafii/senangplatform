@props(['products'])
@if($products->isEmpty())
    <div class="empty"><h2>No published applications</h2><p>Applications will appear here when catalogue entries are published.</p></div>
@else
<div class="hub-grid">
@foreach($products as $product)
    <article class="surface app-tile">
        <div class="tile-heading">
            <x-site.mark :product="$product"/>
            <div><h3>{{ $product->name }}</h3>{{ $product->category }}</div>
        </div>
        <p>{{ Str::limit($product->overview ?: strip_tags(App\Support\EditorialHtml::render($product->solution_content ?? '')->toHtml()),125) }}</p>
        <div class="access-note"><x-hub.icon name="info"/>A separate account may be required.</div>
        <a href="{{ route('hub.detail',$product->slug) }}" aria-label="View details for {{ $product->name }}">View details <span aria-hidden="true">→</span></a>
    </article>
@endforeach
</div>
@endif
