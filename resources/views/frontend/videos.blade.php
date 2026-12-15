<x-site.layout :title="$product->name.' '.__('tutorials')" :description="__('Browse published video tutorials for :name.',['name'=>$product->name])" :parent="['knowledge','Knowledge Centre']">
    <section class="wrap">
        <h1>{{ $product->name }} {{ __('tutorials') }}</h1>
        <p><a href="{{ route('platforms.show',$product->slug) }}">{{ __('View Platform') }} →</a></p>
        <x-site.access :product="$product"/>
        @forelse($videos->groupBy('category_id') as $group)
            <div class="compact">
                <h2>{{ $group->first()->category?->name ?? __('Tutorials') }}</h2>
                <x-site.tutorials :videos="$group"/>
            </div>
        @empty
            <p class="compact">{{ __('No tutorials are published yet.') }}</p>
        @endforelse
    </section>
</x-site.layout>
