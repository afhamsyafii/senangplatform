@props(['product'])
<div class="market-status">
    @if($product->provider)<span>{{ $product->provider }}</span>@endif
    <strong>{{ __($product->access_label) }}</strong>
    <span>{{ $product->access==='account' ? __('Separate account required') : __('A separate account may be required.') }}</span>
</div>
<div class="market-actions">
    @foreach(['saved'=>[$product->saved_at, 'Save','Remove saved'], 'favourite'=>[$product->favourite,'Favourite','Unfavourite']] as $action=>[$active,$add,$remove])
        <form method="post" action="{{ route('hub.'.($action==='saved'?'save':'favourite'),$product->id) }}">
            @csrf @method($active?'DELETE':'PUT')
            <input type="hidden" name="from" value="{{ request()->route()->getName() }}">
            @if(request()->routeIs('hub.detail'))<input type="hidden" name="slug" value="{{ $product->slug }}">@endif
            <button type="submit" @class(['selected'=>$active]) aria-label="{{ __($active?$remove:$add) }} · {{ $product->name }}">
                <x-hub.icon :name="$action==='saved'?'hub.library':'hub.favourites'"/>{{ __($active?$remove:$add) }}
            </button>
        </form>
    @endforeach
    @if($product->can_launch)
        <form method="post" action="{{ route('hub.launch',$product->id) }}">
            @csrf
            <input type="hidden" name="version" value="{{ $product->version_id }}">
            <button class="btn" aria-label="Open application · {{ $product->name }}">Open application →</button>
        </form>
    @endif
</div>
