<x-admin-layout>
    <main id="main" class="main">

    <div class="pagetitle">
      <h1>Solutions</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Solutions</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title m-0">Solutions</h5>

                    <a href="{{ route('solutions.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Create Solution
                    </a>
                </div>

                <div class="solution-grid">

                @foreach ($solutions as $solution )
                    <!-- CARD -->
                    <div class="solution-card color">

                        <div class="color-bar" style="background: {{ $solution->theme_color }};"></div>

                        <div class="card-content">

                            <!-- Top Section -->
                            <div class="card-top">

                                <div class="icon-box">
                                    <img src="{{ \App\Support\Destination::image($solution->logo_path) ?? '/favicon.ico' }}" alt="{{ $solution->name }} Logo" class="logo-img">
                                    
                                </div>

                                

                                <div class="actions">

                                    <!-- Edit -->
                                    <a href="{{ route('solutions.edit', $solution->id) }}" class="action-btn edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('solutions.destroy', $solution->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn delete" style="color: red;"
                                            onclick="return confirm('Delete this solution?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>

                            </div>
                            
                            <div class="solution-title" style="display: flex; flex-direction: row; align-items: center; gap: 10px;">
                                <h3>{{ $solution->name }}</h3>

                                @if($solution->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </div>

                            

                            <p class="category">{{ $solution->category }}</p>

                            <p class="desc">
                                {{ $solution->overview }}
                            </p>

                            <div class="badges">

                                @php
                                $badges = is_array($solution->badges)
                                    ? $solution->badges
                                    : json_decode($solution->badges, true);
                                @endphp

                                @foreach(array_filter($badges ?? []) as $badge)

                                <span class="badge"
                                    style="background: {{ $solution->theme_color }}20; color: {{ $solution->theme_color }};">
                                    {{ $badge }}
                                </span>

                                @endforeach

                            </div>

                            <hr>

                            <!-- Stats Sectaion -->
                            <div class="stats">

                                <div>
                                    <p>Features</p>
                                    <div class="stat-value">
                                        <b>{{ $solution->features()->count() }}</b>

                                        <a href="/admin/solutions/{{ $solution->id }}/feature" class="mini-edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </div>
                                </div>

                                <div>
                                    <p>Pricing</p>
                                    <div class="stat-value">
                                        <b>{{ $solution->pricingPlans()->count() }}</b>

                                        <a href="/admin/solutions/{{ $solution->id }}/pricing" class="mini-edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </div>
                                </div>

                                <div>
                                    <p>Videos</p>
                                    <div class="stat-value">
                                        <b>{{ $solution->videos()->count() }}</b>

                                        <a href="/admin/solutions/{{ $solution->id }}/videos" class="mini-edit">
                                            <i class="bi bi-play-btn"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach
                    
                </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->
</x-admin-layout>

  

