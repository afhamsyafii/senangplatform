<x-hub.layout title="Recently Accessed">
    <h1>Recently Accessed</h1>
    <p class="subtitle">Your latest redirect per application. A redirect does not confirm a sign-in with the provider.</p>
    <details class="surface history-clear">
        <summary>Clear history</summary>
        <form method="post" action="{{ route('hub.clear') }}">
            @csrf @method('delete')
            <p>This removes all your recent redirects, including unavailable applications. Restricted security records remain.</p>
            <label><input type="checkbox" name="confirm" required> Clear all my recent history</label>
            <button class="btn">Confirm clear history</button>
        </form>
    </details>
    @if($products->count())
        <h2 class="hub-heading">Latest redirects</h2>
        <x-hub.cards :products="$products"/>
        <x-site.pager :items="$products"/>
    @else
        <div class="empty"><h2>No recent applications to show</h2><a href="{{ route('hub.apps') }}">Explore applications →</a></div>
    @endif
</x-hub.layout>
