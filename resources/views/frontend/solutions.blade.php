<x-site.layout title="Business solutions" description="Explore software by business need and compare the published platforms in each category.">
    <section class="wrap">
        <h1>{{ __('Business solutions') }}</h1>
        <p class="lead">{{ __('Start with the work you need to do. Select a platform for details or explore the whole category.') }}</p>
        @forelse($groups as $category=>$items)
            <article class="split compact usecase">
                <div><h2>{{ $category }}</h2>
                    <p>{{ __('usecases')[mb_strtolower($category)] ?? __('Compare the published options for :category.',['category'=>$category]) }}</p>
                    <a href="{{ route('platforms.index',['category'=>$category]) }}">{{ __('Browse :category',['category'=>$category]) }} →</a>
                </div>
                <div>@foreach($items as $item)
                    <a href="{{ route('platforms.show',$item->slug) }}">{{ $item->name }} →</a>
                    <p>{{ Str::limit($item->overview,180) }}</p>
                @endforeach</div>
            </article>
        @empty
            <p class="empty">{{ __('No published solutions yet.') }}</p>
        @endforelse
        <a class="btn" href="{{ route('contact') }}">{{ __('Ask about a solution') }}</a>
    </section>
</x-site.layout>
