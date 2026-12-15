@props(['product'])
<div class="actions">
    @if($site = App\Support\Destination::product($product->slug,$product->solution_url))
        <a class="btn" href="{{ $site }}" target="_blank" rel="noopener noreferrer">{{ __('Visit Website') }} <x-site.arrow/></a>
    @else
        <strong class="pending">{{ __('Website pending verification.') }}</strong>
    @endif
    <a href="{{ route('contact') }}">{{ __('Contact Us') }} →</a>
</div>
