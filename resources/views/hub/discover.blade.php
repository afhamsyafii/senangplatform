<x-hub.layout title="Discover">
    <h1>Discover by category</h1>
    <p class="subtitle">Explore published applications grouped by their catalogue category.</p>
    <div class="hub-grid">
        @forelse($groups as $group)
            <a class="surface destination" href="{{ route('hub.apps',['category'=>$group->category]) }}">
                <x-hub.icon name="hub.apps"/>
                <h2>{{ $group->category ?: 'All applications' }}</h2>
                {{ trans_choice(':count application|:count applications',$group->getAttribute('total')) }} →
            </a>
        @empty
            <p>No published applications yet.</p>
        @endforelse
    </div>
    <x-site.pager :items="$groups"/>
</x-hub.layout>
