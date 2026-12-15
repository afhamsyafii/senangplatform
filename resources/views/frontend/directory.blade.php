<x-site.layout title="Explore Digital Platforms" description="Search the Senang catalogue by platform name, description or category." :filters="$filters">
    <section class="wrap compact">
        <h1>{{ __('Explore Digital Platforms') }}</h1>
        <p class="lead">{{ __('Find software by name, task or category. No account required.') }}</p>
        <x-site.search :filters="$filters" reset="platforms.index" placeholder="Search platforms" :labels="['category'=>'Category','sort'=>'Sort by']"
            :options="['category'=>[''=>__('All categories')]+$categories->combine($categories)->all(),'sort'=>['default'=>__('Catalogue order'),'az'=>__('Name A–Z'),'za'=>__('Name Z–A')]]"/>
        <p role="status">{{ trans_choice(':count platform|:count platforms',$products->total()) }}</p>
        @if($products->isEmpty())
            <div class="empty">
                <h2>{{ $categories->isEmpty() ? __('No published platforms') : (isset($filters['q']) ? __('No matching platforms') : (isset($filters['category']) ? __('No platforms in this category') : __('No results on this page'))) }}</h2>
                <a href="{{ route('platforms.index') }}">{{ __('Browse all platforms') }} →</a>
            </div>
        @else
            <div class="grid">@foreach($products as $product)<x-site.card :product="$product"/>@endforeach</div>
            <x-site.pager :items="$products"/>
        @endif
    </section>
</x-site.layout>
