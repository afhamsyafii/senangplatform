@props(['title'])
<section class="empty">
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $slot }}</p>
    </div>
    {{ $illustration ?? '' }}
</section>
