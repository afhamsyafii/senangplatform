@props(['items'])
@if($items->hasPages())
<nav aria-label="{{ __('Pagination') }}" class="row compact">
    @if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}" rel="prev">← {{ __('Previous') }}</a>@endif
    <span>{{ __('Page :page of :total',['page'=>$items->currentPage(),'total'=>$items->lastPage()]) }}</span>
    @if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}" rel="next">{{ __('Next') }} →</a>@endif
</nav>
@endif
