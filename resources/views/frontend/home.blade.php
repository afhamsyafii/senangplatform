<x-front-layout>

    <section class="hero">
  
        <!-- Floating Elements -->
        <div class="floating-container">
            <div class="floating circle1"></div>
            <div class="floating circle2"></div>
            <div class="floating circle3"></div>
            <div class="floating circle4"></div>
        </div>

        <!-- Background Grid -->
        <div class="grid-overlay"></div>

        <div class="hero-content">

            <!-- Icon Trio -->
            <div class="icon-trio">
            <div class="icon-box">✨</div>
            <div class="icon-box">🌐</div>
            <div class="icon-box">⚡</div>
            </div>

            <!-- Headline -->
            <h1 class="hero-title">
            One Platform.<br>
            Multiple Solutions.<br>
            <span>Infinite Possibilities.</span>
            </h1>

            <!-- Subheading -->
            <p class="hero-subtitle">
            Senang Platform unifies all Senang solutions into one connected digital ecosystem 
            for businesses, organizations and communities.
            </p>

            <!-- CTA Buttons -->
            <div class="hero-buttons">
            <a class="btn-primary-hero" href="#solutions">Explore Solutions</a>
            <a class="btn-outline-hero" href="/contact-us">Request Demo</a>
            </div>

            <!-- Trust Indicators -->
            <div class="trusted">
            <p>Trusted by</p>

            <div class="trusted-list">
                <span>Government Agencies</span>
                <span>•</span>
                <span>Enterprises</span>
                <span>•</span>
                <span>SMEs</span>
                <span>•</span>
                <span>Communities</span>
            </div>
            </div>

        </div>
    </section>



    <section class="solution-tabs" id="solutions">
        <div class="tabs-container">
            <div class="header-title">
                <h2>Our Senang Solutions</h2>
                <p>Choose a solution to learn more</p>
            </div>

            <div class="carousel-wrapper" >
                <button class="nav prev" aria-label="Previous solution" id="prevBtn">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="gradient-left"></div>

                <div class="carousel-track" id="carouselTrack">
                    @foreach ($solutions as $solution)
                        <div class="carousel-item" tabindex="0" role="button"
                            data-id="{{ $solution->slug }}"
                            style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }}">
                            
                            <div class="img">
                                @if($logo = \App\Support\Destination::image($solution->logo_path))
                                    <img src="{{ $logo }}" alt="">
                                @else
                                    <i class="bi bi-grid" aria-hidden="true"></i>
                                @endif
                            </div>

                            <p>{{ $solution->name }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="gradient-right"></div>

                <button class="nav next" aria-label="Next solution" id="nextBtn">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            

        </div>
    </section>

    <section class="stickyInfoBar">
        @foreach ( $solutions as $index => $solution )
        <div class="info-bar {{ $index === 0 ? 'active' : '' }}" id="info-{{ $solution->slug }}"
        style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }};">
            
                <div class="tab-info-container">

                    <!-- Left -->
                    <div class="info-left">
                        <small>Solution Category</small>
                        <p>{{ $solution->category }}</p>
                    </div>

                    <!-- Center -->
                    <div class="info-center" style=" --theme-color: {{ \App\Support\Destination::color($solution->theme_color) }} ;">
                        <h2>{{ $solution->name }}</h2>
                        
                                @php
                                    $badges = is_array($solution->badges)
                                        ? $solution->badges
                                        : json_decode($solution->badges, true);
                                @endphp

                                

                                <div class="badges">
                                    @foreach(array_filter($badges ?? []) as $badge)
                                    <span 
                                        style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }};">
                                        {{ $badge }}
                                    </span>
                                    @endforeach
                                </div>

                                
                    </div>

                    <!-- Right -->
                    <div class="info-right">
                        <x-product-link :solution="$solution" />
                        <a href="/contact-us" class="info-btn btn-primary">
                            <i class="fas fa-phone"></i> Request Demo
                        </a>
                    </div>

                </div>
            
            
        </div>
        @endforeach
    </section>

    <section class="dynamic-section">
        <div class="container">
            
            @foreach ( $solutions as $index => $solution )
            <div class="tab-dynamic {{ $index === 0 ? 'active' : '' }}" id="dynamic-{{ $solution->slug }}">
                <div class="s-overview" >
                    <h3>Overview</h3>
                    <p class="o-subs">{{ $solution->overview }}</p>
                </div>

                <div class="feature-list">
                    <h3>Key Features</h3>

                    @if($solution->features && $solution->features->count())
                        <div class="feature-grid">
                            @foreach ($solution->features as $feature)
                                <div class="feature-card" style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }};">

                                    @if(!empty($feature->icon_text))
                                        <!-- TEXT ICON (Priority) -->
                                        <i class="{{ $feature->icon_text }} icon"></i>
                                    @elseif(!empty($feature->icon_path))
                                        <!-- IMAGE ICON (Fallback) -->
                                        <img src="{{ \App\Support\Destination::image($feature->icon_path) ?? '/favicon.ico' }}" alt="{{ $feature->feature_name }}" class="icon-img icon">
                                    @endif

                                    <h4>{{ $feature->feature_name }}</h4>
                                    <p>{{ $feature->feature_description }}</p>

                                </div>


                            @endforeach
                        </div>
                    @endif

                </div>

                <div class="solution-content mce-content-body">
                   {{ \App\Support\EditorialHtml::render($solution->solution_content) }}
                </div>

            </div>
            @endforeach
            
        </div>
    </section>

    <section class="video-section">
        <div class="container">

            @foreach ($solutions as $index => $solution)
            <div class="tab-video {{ $index === 0 ? 'active' : '' }}" 
                id="video-{{ $solution->slug }}">

                @if($solution->videos && $solution->videos->count())

                    <!-- HEADER -->
                    <div class="video-header">
                        <div>
                            <h2>Video Tutorials</h2>
                            <p>
                                Learn how to use {{ $solution->name }} effectively
                            </p>
                        </div>

                        @if(preg_match('/^[a-z0-9-]+$/D', $solution->slug) && !in_array($solution->slug, ['admin','hub'], true))
                        <a href="{{ route('solutions.videos', ['slug' => $solution->slug]) }}"
                        class="video-btn"
                        style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }} ;">
                            View All Videos →
                        </a>
                        @endif
                    </div>

                    <!-- GRID -->
                    <div class="video-grid">

                        @foreach ($solution->videos->take(3) as $video)
                        @continue(! ($media = \App\Support\Destination::video($video->video_type, $video->video_url)))
                        <a class="video-card" data-tutorial href="{{ $media }}">
                            <!-- THUMBNAIL -->
                            <div class="video-thumb">

                                @if($video->thumbnail_path)
                                    <img src="{{ \App\Support\Destination::image($video->thumbnail_path) ?? '/favicon.ico' }}">
                                @elseif($video->video_type == 'youtube')
                                    <img src="{{ asset('img/ctabg.png') }}">
                                @endif

                                <!-- OVERLAY -->
                                <div class="video-overlay">
                                    <div class="play-btn"
                                        style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }} ;">
                                        <i class="bi bi-caret-right-fill"></i>
                                    </div>
                                </div>

                            </div>

                            <!-- INFO -->
                            <div class="video-info">
                                <h3>{{ $video->title }}</h3>
                                <p>{{ $video->description }}</p>
                            </div>

                        </a>
                        @endforeach

                    </div>

                @else
                    <!-- EMPTY STATE -->
                    <div class="video-empty">
                        <i class="bi bi-camera-video"></i>
                        <h3>Video Tutorials Coming Soon</h3>
                        <p>
                            We're creating helpful video content for {{ $solution->name }}
                        </p>
                    </div>
                @endif

            </div>
            @endforeach

        </div>
    </section>









    @foreach ($solutions as $index => $solution)
    <section class="pricing-section {{ $index === 0 ? 'active' : '' }}" 
            id="pricing2-{{ $solution->slug }}" 
            style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }};
        ">

        <div class="container">

            <div class="tab-pricing">

                <!-- Header -->
                <h1>Choose Your Plan</h1>
                <p class="subtitle">
                    Select the perfect plan for {{ $solution->name }}
                </p>

                <!-- Toggle -->
                <div class="toggle" style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }}">
                    <button class="monthlyBtn active">Monthly</button>
                    <button class="yearlyBtn">Yearly <span>Saver</span></button>
                </div>

                <!-- Pricing -->
                <div class="pricing">

                    @foreach ($solution->pricingPlans as $plan)
                        <div class="card {{ $plan->is_popular ? 'popular' : '' }}"
                            style="{{ $plan->is_popular ? 'border: 1px solid '.\App\Support\Destination::color($solution->theme_color) : '' }}">

                            @if($plan->is_popular)
                                <div class="badge"
                                    style="--theme-color: {{ \App\Support\Destination::color($solution->theme_color) }};">
                                    Most Popular
                                </div>
                            @endif

                            <h3>{{ $plan->plan_name }}</h3>

                            <div class="price">
                                @if($plan->monthly_price)
                                    <span class="price-value"
                                        data-monthly="{{ $plan->monthly_price }}"
                                        data-yearly="{{ $plan->yearly_price }}">
                                        RM {{ number_format($plan->monthly_price, 2, '.', ',') }}
                                    </span>
                                    <span class="price-label">/mo</span>
                                @else
                                    Custom
                                @endif
                            </div>

                            <ul class="features">
                                @foreach ($plan->features ?? [] as $feature)
                                    <li><i class="bi bi-check-lg"></i>{{ $feature }}</li>
                                @endforeach
                            </ul>

                            @if($cta = \App\Support\Destination::product($solution->slug, $plan->cta_url) ?? (str_starts_with($plan->cta_url ?? '', '/') ? \App\Support\Destination::link($plan->cta_url) : null))
                                <a href="{{ $cta }}" class="btn {{ $plan->is_popular ? 'btn-theme' : 'btn-dark' }}">{{ $plan->cta_text ?? 'Get Started' }}</a>
                            @else
                                <span>{{ __('Link unavailable') }}</span>
                            @endif
                        </div>
                    @endforeach

                </div>

                <p class="infotext">
                    All plans include 14-day free trial. No credit card required.
                </p>

            </div>

        </div>
    </section>
    @endforeach
</x-front-layout>
