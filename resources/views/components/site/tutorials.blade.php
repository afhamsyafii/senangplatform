@props(['videos'])
<div class="grid three">
    @foreach($videos as $video)
        <article class="panel lesson">
            <small>{{ $video->category?->name }} · {{ $video->solution->name }}</small>
            <h3>{{ $video->title }}</h3>
            @if($video->description)<p>{{ Str::limit($video->description,160) }}</p>@endif
            @if($media = App\Services\PublicCatalogue::playable($video))
                <a href="{{ $media }}" data-tutorial rel="noopener noreferrer" aria-label="{{ __('Play tutorial') }} — {{ $video->title }}"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 14 14" fill="currentColor"><path d="M2 1L13 7 2 13Z"/></svg> {{ __('Play tutorial') }}</a>
            @else
                <span>{{ __('Video unavailable') }}</span>
            @endif
            @unless(request()->routeIs('solutions.videos'))
                <a href="{{ route('solutions.videos',$video->solution->slug) }}">{{ $video->solution->name }} {{ __('tutorials') }} →</a>
            @endunless
        </article>
    @endforeach
</div>
