<x-hub.layout title="Applications">
    <h1>Applications</h1>
    <p class="subtitle">Browse the published catalogue. External applications manage their own accounts.</p>
    <x-site.search :filters="$filters" reset="hub.apps" placeholder="Search applications" :labels="['category'=>'Category','sort'=>'Sort by']"
        :options="['category'=>[''=>__('All categories')]+$categories->combine($categories)->all(),'sort'=>['default'=>__('Catalogue order'),'az'=>__('Name A–Z'),'za'=>__('Name Z–A')]]"/>
    <h2 class="result-count">{{ trans_choice(':count application|:count applications',$products->total()) }}</h2>
    @if($products->isEmpty() && ($products->total() || App\Services\PublicCatalogue::products()->exists()))
        <div class="empty"><h2>No matching applications on this page</h2><a href="{{ route('hub.apps') }}">Reset filters</a></div>
    @else
        <x-hub.cards :products="$products"/>
    @endif
    <x-site.pager :items="$products"/>
</x-hub.layout>
