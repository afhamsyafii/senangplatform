<x-front-layout>



<section class="sv-video-wrapper">

    <section class="stickyInfoBar">

    <div class="info-bar active"
         style="--theme-color: {{ $solution->theme_color }};">

        <div class="tab-info-container">

            <!-- LEFT -->
            <div class="info-left">
                <small>Solution Category</small>
                <p>{{ $solution->category }}</p>
            </div>

            <!-- CENTER -->
            <div class="info-center"
                 style="--theme-color: {{ $solution->theme_color }};">

                <h2>{{ $solution->name }}</h2>

                @php
                    $badges = is_array($solution->badges)
                        ? $solution->badges
                        : json_decode($solution->badges, true);
                @endphp

                <div class="badges">
                    @foreach(array_filter($badges ?? []) as $badge)
                        <span style="--theme-color: {{ $solution->theme_color }};">
                            {{ $badge }}
                        </span>
                    @endforeach
                </div>

            </div>

            <!-- RIGHT -->
            <div class="info-right">

                @if($solution->solution_url)
                <a target="_blank"
                   href="{{ $solution->solution_url }}"
                   class="info-btn btn-outline">
                    <i class="fas fa-external-link-alt"></i> Visit Website
                </a>
                @endif

                <a href="/contact-us" class="info-btn btn-primary">
                    <i class="fas fa-phone"></i> Request Demo
                </a>

            </div>

        </div>

    </div>

</section>


    <!-- VIDEO CONTENT -->
    <div class="container2 py-5">
        <a href="#" class="sv-back-link" onclick="goBackWithScroll(event)">
    ← Back
</a>

    <div class="sv-layout">

        <!-- SIDEBAR -->
        <aside class="sv-sidebar">
            <div class="sv-sticky">

                <h5 class="sv-side-title">Categories</h5>

                <ul class="sv-side-list">
                    @foreach($categories as $cat)
                        <li>
                            <a href="#{{ $cat['slug'] }}" class="sv-side-link">
                                {{ $cat['name'] }}
                                <span>{{ $cat['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="sv-main">


            @forelse($groupedVideos as $categoryName => $videos)

                @if($videos->count())

                @php
                    $slug = \Illuminate\Support\Str::slug($categoryName);
                @endphp

                <!-- CATEGORY SECTION -->
                <div class="sv-category-block mb-5" id="{{ $slug }}">

                    <!-- Category Title -->
                    <div class="sv-category-head">
                        <h3>{{ $categoryName }}</h3>
                        <span class="sv-count">{{ $videos->count() }} videos</span>
                    </div>

                    <!-- GRID -->
                    <div class="sv-card-grid">

                        @foreach($videos as $video)

                        <div class="sv-col">

                            <a href="
                                @if($video->video_type == 'youtube')
                                    https://www.youtube.com/watch?v={{ \Illuminate\Support\Str::afterLast($video->video_url, '=') }}
                                @else
                                    {{ asset('storage/'.$video->video_url) }}
                                @endif
                            "
                            class="sv-card glightbox"
                            data-type="video">

                                <!-- THUMB -->
                                <div class="sv-thumb">

                                    @if($video->thumbnail_path)
                                        <img src="{{ asset('storage/'.$video->thumbnail_path) }}">
                                    @elseif($video->video_type == 'youtube')
                                        <img src="https://img.youtube.com/vi/{{ \Illuminate\Support\Str::afterLast($video->video_url, '=') }}/0.jpg">
                                    @endif

                                    <div class="sv-overlay">
                                        <div class="sv-play"
                                            style="--theme-color: {{ $solution->theme_color }};">
                                            <i class="bi bi-caret-right-fill"></i>
                                        </div>
                                    </div>

                                    @if($video->duration)
                                    <span class="sv-time">⏱ {{ $video->duration }}</span>
                                    @endif

                                </div>

                                <!-- INFO -->
                                <div class="sv-body">
                                    <h5>{{ $video->title }}</h5>
                                    <p>{{ $video->description }}</p>
                                </div>

                            </a>

                        </div>

                        @endforeach

                    </div>

                </div>

                @endif

            @empty

            <div class="sv-empty text-center">
                <h3>No Videos Available</h3>
                <p>We are preparing tutorials for {{ $solution->name }}</p>
            </div>

            @endforelse

        </div>

    </div>

</div>

</section>

<!-- GLIGHTBOX -->
<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
GLightbox({
    selector: '.glightbox',
    autoplayVideos: true
});


// SAVE scroll position before leaving page
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function () {
        localStorage.setItem('scrollPosition', window.scrollY);
    });
});

// RESTORE scroll position when page loads
window.addEventListener('load', function () {
    const scrollPosition = localStorage.getItem('scrollPosition');

    if (scrollPosition) {
        window.scrollTo({
            top: parseInt(scrollPosition),
            behavior: 'instant'
        });

        localStorage.removeItem('scrollPosition'); // clean after use
    }
});

// BACK BUTTON FUNCTION
function goBackWithScroll(e) {
    e.preventDefault();

    // go back in history
    window.history.back();
}

</script>

</x-front-layout>