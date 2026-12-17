<x-hub.layout :title="__('Recommendations')">
    <h1>{{ __('Recommendations') }}</h1>
    <p class="subtitle">{{ __('Discover applications beyond your saved list. Suggestions do not grant external access.') }}</p>
    <div class="surface suggestion-settings">
        <div>
            <h2>{{ $enabled ? __('Personalisation is on') : __('Personalisation is off') }}</h2>
            <p>{{ $enabled ? __('We use only your selected interests and industry. Featured applications get a small boost.') : __('Only featured applications can appear here. Your preferences are unchanged.') }}</p>
            <a href="{{ route('hub.preferences') }}">{{ __('Edit preferences') }} →</a>
        </div>
        <form method="post" action="{{ route('hub.personalisation') }}">
            @csrf @method('PUT')
            <input type="hidden" name="enabled" value="{{ $enabled ? 0 : 1 }}">
            <button>{{ $enabled ? __('Turn off personalisation') : __('Turn on personalisation') }}</button>
        </form>
    </div>
    @if($items->isNotEmpty())
        <h2 class="hub-heading">{{ $matched ? __('Recommended for you') : __('Featured applications') }}</h2>
        <x-hub.cards :products="$items"/>
    @else
        <div class="empty">
            <h2>{{ __('No suggestions right now') }}</h2>
            <p>{{ __('Try changing your preferences or browse the full catalogue.') }}</p>
            <a href="{{ route('hub.apps') }}">{{ __('Browse all applications') }} →</a>
        </div>
    @endif
    @if($dismissals->total())
        <div class="row hub-heading">
            <h2>{{ __('Dismissed applications') }}</h2>
            <form method="post" action="{{ route('hub.restoreAll') }}">
                @csrf @method('DELETE')
                <button>{{ __('Restore all') }}</button>
            </form>
        </div>
        <p>{{ __('Dismissals stay in place until you restore them. Restored applications can appear again if eligible.') }}</p>
        <ul class="surface dismissal-list">
            @foreach($dismissals as $entry)
                <li>
                    <span>{{ $entry->name ?? __('Unavailable application') }}</span>
                    <form method="post" action="{{ route('hub.restore',$entry->solution_id) }}">
                        @csrf @method('DELETE')
                        <button aria-label="{{ __('Restore :name',['name'=>$entry->name ?? __('unavailable application')]) }}">{{ __('Restore') }}</button>
                    </form>
                </li>
            @endforeach
        </ul>
        {{ $dismissals->links() }}
    @endif
</x-hub.layout>
