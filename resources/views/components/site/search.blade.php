@props(['filters','options','labels','reset','placeholder'])
<form action="{{ route($reset) }}" class="filters panel" role="search">
    <label>{{ __('Search') }}<input name="q" type="search" maxlength="100" value="{{ $filters['q']??'' }}" placeholder="{{ __($placeholder) }}"></label>
    @foreach($options as $key=>$values)
        <label>{{ __($labels[$key]) }}
            <select name="{{ $key }}">
                @foreach($values as $id=>$label)<option value="{{ $id }}" @selected((string)($filters[$key]??'')===(string)$id)>{{ $label }}</option>@endforeach
            </select>
        </label>
    @endforeach
    <button class="btn">{{ __('Search') }}</button>
    <a href="{{ route($reset) }}">{{ __('Reset') }}</a>
</form>
