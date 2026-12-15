@props(['product'])
@php($logo = App\Support\Destination::image($product->logo_path))
@if($logo && is_file(public_path($logo)))
    <img src="{{ $logo }}" width="54" height="54" alt="" loading="lazy">
@else
    <span aria-hidden="true" class="mark tone-{{ $product->id % 5 }}">{{ mb_strtoupper(mb_substr(preg_replace('/^Senang[ -]*/i', '', $product->name) ?: $product->name,0,1)) }}</span>
@endif
