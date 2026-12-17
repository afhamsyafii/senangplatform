@props(['product'])
<form method="post" action="{{ route('hub.launch',$product->id) }}">
    @csrf
    <input type="hidden" name="version" value="{{ $product->version_id }}">
    <button class="btn" aria-label="Open application · {{ $product->name }}">Open application →</button>
</form>
