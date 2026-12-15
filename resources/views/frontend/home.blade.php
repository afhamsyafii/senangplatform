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
            <button class="btn-primary-hero" onclick="scrollToSolutions()">
                <a href="#solutions">Explore Solutions</a>
            </button>

            <button class="btn-outline-hero">
                Request Demo
            </button>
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

        @php
            $str = Illuminate\Support\Str::class;
            // Get the footer menu
            $solutions = \App\Models\Solutions::with('features', 'pricingPlans', 'videos')
                  ->where('status', 'active')
                  ->get();

            
        @endphp

            <div class="carousel-wrapper" >
                <button class="nav prev" id="prevBtn">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="gradient-left"></div>

                <div class="carousel-track" id="carouselTrack">
                    @foreach ($solutions as $solution)
                        <div class="carousel-item"
                            data-id="{{ $solution->slug }}"
                            style="--theme-color: {{ $solution->theme_color }}">
                            
                            <div class="img">
                                <img src="{{ asset('storage/' . $solution->logo_path) }}" alt="">
                            </div>

                            <p>{{ $solution->name }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="gradient-right"></div>

                <button class="nav next" id="nextBtn">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            

        </div>
    </section>

    <section class="stickyInfoBar">
        @foreach ( $solutions as $index => $solution )
        <div class="info-bar {{ $index === 0 ? 'active' : '' }}" id="info-{{ $solution->slug }}"
        style="--theme-color: {{ $solution->theme_color }};">
            
                <div class="tab-info-container">

                    <!-- Left -->
                    <div class="info-left">
                        <small>Solution Category</small>
                        <p>{{ $solution->category }}</p>
                    </div>

                    <!-- Center -->
                    <div class="info-center" style=" --theme-color: {{ $solution->theme_color }} ;">
                        <h2>{{ $solution->name }}</h2>
                        
                                @php
                                    $badges = is_array($solution->badges)
                                        ? $solution->badges
                                        : json_decode($solution->badges, true);
                                @endphp

                                

                                <div class="badges">
                                    @foreach(array_filter($badges ?? []) as $badge)
                                    <span 
                                        style="--theme-color: {{ $solution->theme_color }};">
                                        {{ $badge }}
                                    </span>
                                    @endforeach
                                </div>

                                
                    </div>

                    <!-- Right -->
                    <div class="info-right">
                        <a target="_blank" href="{{ $solution->solution_url }}" class="info-btn btn-outline" >
                            <i class="fas fa-external-link-alt"></i> Visit Website
                        </a>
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
                                <div class="feature-card" style="--theme-color: {{ $solution->theme_color }};">

                                    @if(!empty($feature->icon_text))
                                        <!-- TEXT ICON (Priority) -->
                                        <i class="{{ $feature->icon_text }} icon"></i>
                                    @elseif(!empty($feature->icon_path))
                                        <!-- IMAGE ICON (Fallback) -->
                                        <img src="{{ asset('storage/' . $feature->icon_path) }}" alt="{{ $feature->feature_name }}" class="icon-img icon">
                                    @endif

                                    <h4>{{ $feature->feature_name }}</h4>
                                    <p>{{ $feature->feature_description }}</p>

                                </div>


                            @endforeach
                        </div>
                    @endif

                </div>

                <div class="solution-content mce-content-body">
                   {!! $solution->solution_content !!}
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

                        <a href="/{{ $solution->slug }}/videos"
                        class="video-btn"
                        style="--theme-color: {{ $solution->theme_color }} ;">
                            View All Videos →
                        </a>
                    </div>

                    <!-- GRID -->
                    <div class="video-grid">

                        @foreach ($solution->videos->take(3) as $video)
                        <div class="video-card"
                            onclick="openVideo('{{ $video->video_url }}')">

                            <!-- THUMBNAIL -->
                            <div class="video-thumb">

                                @if($video->thumbnail_path)
                                    <img src="{{ asset('storage/'.$video->thumbnail_path) }}">
                                @elseif($video->video_type == 'youtube')
                                    <img src="https://img.youtube.com/vi/{{ \Illuminate\Support\Str::afterLast($video->video_url, '=') }}/0.jpg">
                                @endif

                                <!-- OVERLAY -->
                                <div class="video-overlay">
                                    <div class="play-btn"
                                        style="--theme-color: {{ $solution->theme_color }} ;">
                                        <i class="bi bi-caret-right-fill"></i>
                                    </div>
                                </div>

                            </div>

                            <!-- INFO -->
                            <div class="video-info">
                                <h3>{{ $video->title }}</h3>
                                <p>{{ $video->description }}</p>
                            </div>

                        </div>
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
            style="--theme-color: {{ $solution->theme_color }};
        ">

        <div class="container">

            <div class="tab-pricing">

                <!-- Header -->
                <h1>Choose Your Plan</h1>
                <p class="subtitle">
                    Select the perfect plan for {{ $solution->name }}
                </p>

                <!-- Toggle -->
                <div class="toggle" style="--theme-color: {{ $solution->theme_color }}">
                    <button class="monthlyBtn active">Monthly</button>
                    <button class="yearlyBtn">Yearly <span>Saver</span></button>
                </div>

                <!-- Pricing -->
                <div class="pricing">

                    @foreach ($solution->pricingPlans as $plan)
                        <div class="card {{ $plan->is_popular ? 'popular' : '' }}"
                            style="{{ $plan->is_popular ? 'border: 1px solid '.$solution->theme_color : '' }}">

                            @if($plan->is_popular)
                                <div class="badge"
                                    style="--theme-color: {{ $solution->theme_color }};">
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

                            <a href="{{ $plan->cta_url ?? '#' }}">
                                <button class="btn {{ $plan->is_popular ? 'btn-theme' : 'btn-dark' }}"
                                    style="{{ $plan->is_popular ? 'background: '.$solution->theme_color.'; color:#fff;' : '' }}">
                                    {{ $plan->cta_text ?? 'Get Started' }}
                                </button>
                            </a>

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




    <script>
document.addEventListener("DOMContentLoaded", function () {

    const track = document.getElementById("carouselTrack");
    const items = Array.from(track.children);
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    let currentIndex = 0;
    let autoScroll = true;
    let autoScrollTimer;

    // 🔁 CREATE LOOP (CLONE ITEMS 3X)
    const cloneItems = () => {
        const cloneBefore = items.map(el => el.cloneNode(true));
        const cloneAfter = items.map(el => el.cloneNode(true));

        cloneBefore.forEach(el => track.append(el));
        cloneAfter.forEach(el => track.append(el));
    };

    cloneItems();

    const allItems = Array.from(track.children);
    const originalLength = items.length;
    const startIndex = originalLength; // middle set

    currentIndex = startIndex;

    // 🎯 CENTER ITEM
    function centerItem(index) {
        const item = allItems[index];
        const containerWidth = track.offsetWidth;
        const itemLeft = item.offsetLeft;
        const itemWidth = item.offsetWidth;

        const scrollLeft = itemLeft - (containerWidth / 2) + (itemWidth / 2);

        track.scrollTo({
            left: scrollLeft,
            behavior: "smooth"
        });

        // ACTIVE STATE
        document.querySelectorAll(".carousel-item").forEach(el => el.classList.remove("active"));
        item.classList.add("active");

        syncTabs(item.dataset.id);
    }

    // 🔄 SYNC WITH YOUR EXISTING TAB SYSTEM
    function syncTabs(slug) {
        document.querySelectorAll(".tab-card").forEach(c => c.classList.remove("active"));
        document.querySelectorAll(".info-bar").forEach(i => i.classList.remove("active"));
        document.querySelectorAll(".tab-dynamic").forEach(d => d.classList.remove("active"));
        document.querySelectorAll(".tab-video").forEach(v => v.classList.remove("active"));
        document.querySelectorAll(".pricing-section").forEach(p => p.classList.remove("active"));

        document.querySelector(`[data-tab="${slug}"]`)?.classList.add("active");
        document.getElementById("info-" + slug)?.classList.add("active");
        document.getElementById("dynamic-" + slug)?.classList.add("active");
        document.getElementById("video-" + slug)?.classList.add("active");
        document.getElementById("pricing2-" + slug)?.classList.add("active");
    }

    // ▶ NEXT / PREV
    function goNext() {
        currentIndex++;
        centerItem(currentIndex);
    }

    function goPrev() {
        currentIndex--;
        centerItem(currentIndex);
    }

    nextBtn.addEventListener("click", goNext);
    prevBtn.addEventListener("click", goPrev);

    // 🖱 CLICK ITEM
    track.addEventListener("click", function (e) {
        const item = e.target.closest(".carousel-item");
        if (!item) return;

        currentIndex = allItems.indexOf(item);
        centerItem(currentIndex);
    });



    // 🚀 INIT
    setTimeout(() => {
        centerItem(currentIndex);
    }, 200);

});

// PRICING TOGGLE
    document.querySelectorAll(".tab-pricing").forEach(section => {

        const monthlyBtn = section.querySelector(".monthlyBtn");
        const yearlyBtn = section.querySelector(".yearlyBtn");
        const prices = section.querySelectorAll(".price-value");
        const labels = section.querySelectorAll(".price-label");

        if (!monthlyBtn || !yearlyBtn) return;

        // Formatter for MYR
        const formatCurrency = (value) => {
            return new Intl.NumberFormat('en-MY', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);
        };

        monthlyBtn.onclick = () => {
            monthlyBtn.classList.add("active");
            yearlyBtn.classList.remove("active");

            prices.forEach(price => {
                let val = parseFloat(price.dataset.monthly || 0);
                price.innerText = "RM " + formatCurrency(val);
            });

            labels.forEach(label => label.innerText = "/mo");
        };

        yearlyBtn.onclick = () => {
            yearlyBtn.classList.add("active");
            monthlyBtn.classList.remove("active");

            prices.forEach(price => {
                let val = parseFloat(price.dataset.yearly || 0);
                price.innerText = "RM " + formatCurrency(val);
            });

            labels.forEach(label => label.innerText = "/yr");
        };

    });

    function openVideo(url) {
        window.open(url, '_blank');
    }




</script>



</x-front-layout>