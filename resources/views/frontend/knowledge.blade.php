<x-site.layout title="Knowledge Centre" description="Find video tutorials by software platform and topic." :filters="$filters">
    <section class="wrap">
        <h1>{{ __('Knowledge Centre') }}</h1>
        <p class="lead">{{ __('Choose a platform or topic to find a video walkthrough.') }}</p>
        <x-site.search :filters="$filters" :options="['platform'=>[''=>__('All platforms')]+$platforms->all(),'topic'=>[''=>__('All topics')]+$topics->all()]"
            :labels="['platform'=>'Platform','topic'=>'Topic']" reset="knowledge" placeholder="Search tutorials"/>
        <p role="status">{{ trans_choice(':count tutorial|:count tutorials',$videos->total()) }}</p>
        @if($videos->isEmpty())
            <div class="empty">{{ __('No tutorials found.') }} <a href="{{ route('knowledge') }}">{{ __('Reset filters') }}</a></div>
        @else
            <x-site.tutorials :videos="$videos"/>
            <x-site.pager :items="$videos"/>
        @endif
    </section>
</x-site.layout>
