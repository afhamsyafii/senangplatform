@props(['solution'])
@if($url = \App\Support\Destination::product($solution->slug, $solution->solution_url))
    <a target="_blank" rel="noopener noreferrer" href="{{ $url }}" class="info-btn btn-outline">
        <i class="fas fa-external-link-alt"></i> {{ __('Visit Website') }}
    </a>
@else
    <span class="info-btn btn-outline">{{ __('Website pending verification') }}</span>
@endif
