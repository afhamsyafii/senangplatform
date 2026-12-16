<x-hub.layout :title="$stars?'Favourites':'My Applications'">
    <h1>{{ $stars?'Favourites':'My Applications' }}</h1>
    <p class="subtitle">Saving an application keeps it here for easy access. It does not create an external account or subscription.</p>
    <div class="collection-links">
        <a href="{{ route($stars?'hub.library':'hub.favourites') }}">{{ $stars?'All saved applications':'View favourites' }} →</a>
        <a href="{{ route('hub.apps') }}">Browse catalogue →</a>
    </div>
    @if($products->total() || $filters)
        <form class="surface library-filters">
            <label>Category<select name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)<option @selected(($filters['category']??'')===$category)>{{ $category }}</option>@endforeach
            </select></label>
            <label>Sort by<select name="sort">
                @foreach(['default'=>'Catalogue order','az'=>'Name A–Z','za'=>'Name Z–A'] as $id=>$name)
                    <option value="{{ $id }}" @selected(($filters['sort']??'')===$id)>{{ $name }}</option>
                @endforeach
            </select></label>
            <button class="btn">Apply</button>
            <a href="{{ route(request()->route()->getName()) }}">Reset</a>
        </form>
    @endif
    <h2 class="hub-heading">{{ $products->total() }} {{ $stars?trans_choice('favourite|favourites',$products->total()):'saved' }}{{ isset($filters['category'])?' in this category':'' }}</h2>
    @if($products->count())
        <x-hub.cards :products="$products"/>
    @else
        <div class="empty">{{ $filters?'No matches on this page.':($stars?'Favourite an application to pin it to your overview.':'Save useful applications from the catalogue to build your personal workspace.') }}</div>
    @endif
    <x-site.pager :items="$products"/>
    @if($unavailable && $unavailable->total())
        <h2 class="hub-heading">Unavailable saved items</h2>
        @foreach($unavailable as $item)
            <form class="surface row" method="post" action="{{ route('hub.remove',$item->solution_id) }}">
                @csrf @method('delete')
                <input type="hidden" name="from" value="hub.library">
                Application unavailable <button>Remove saved item</button>
            </form>
        @endforeach
        <x-site.pager :items="$unavailable"/>
    @endif
</x-hub.layout>
