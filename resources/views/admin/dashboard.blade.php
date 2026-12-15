<x-admin-layout>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/admin">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

            <!-- Visitors Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filter</h6>
                    </li>
                    <li><a class="dropdown-item visitor-filter" href="#" data-filter="today">Today</a></li>
                    <li><a class="dropdown-item visitor-filter" href="#" data-filter="month">This Month</a></li>
                    <li><a class="dropdown-item visitor-filter" href="#" data-filter="total">All Time</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Visitors <span id="visitor-filter-label">| Today</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6 id="visitor-count">{{ $todayVisits }}</h6>
                      <span class="text-muted small pt-2 ps-1" id="visitor-count-label">Today</span>
                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Visitors Card -->

            <script>
            document.addEventListener("DOMContentLoaded", function () {
              const todayCount = {{ $todayVisits }};
              const monthCount = {{ $monthlyVisits }};
              const totalCount = {{ $totalVisits }};

              const countElement = document.getElementById("visitor-count");
              const labelElement = document.getElementById("visitor-count-label");
              const filterLabel = document.getElementById("visitor-filter-label");

              document.querySelectorAll(".visitor-filter").forEach(item => {
                item.addEventListener("click", (e) => {
                  e.preventDefault();
                  const filter = e.target.getAttribute("data-filter");

                  if (filter === "today") {
                    countElement.textContent = todayCount;
                    labelElement.textContent = "Today";
                    filterLabel.textContent = "| Today";
                  } else if (filter === "month") {
                    countElement.textContent = monthCount;
                    labelElement.textContent = "This Month";
                    filterLabel.textContent = "| This Month";
                  } else if (filter === "total") {
                    countElement.textContent = totalCount;
                    labelElement.textContent = "All Time";
                    filterLabel.textContent = "| All Time";
                  }
                });
              });
            });
            </script>



            <!-- News Counter Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filter</h6>
                    </li>
                    <li><a class="dropdown-item filter-option" data-count="{{ $totalSolutions }}" href="#">Total Solutions</a></li> 
                    
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title"> Solutions <span>| Posted</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-newspaper"></i>
                    </div>
                    <div class="ps-3">
                      <h6 id="info-count">{{ $totalSolutions }}</h6>
                      <span class="text-muted small pt-2 ps-1" id="selected-category"> Total Solutions</span>

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End News Counter Card -->

            <script>
              document.addEventListener("DOMContentLoaded", function () {
                  const filterOptions = document.querySelectorAll(".filter-option");
                  const infoCount = document.getElementById("info-count");
                  const selectedCategory = document.getElementById("selected-category");

                  filterOptions.forEach(option => {
                      option.addEventListener("click", function (event) {
                          event.preventDefault(); 
                          let count = this.getAttribute("data-count"); 
                          let categoryText = this.textContent; 

                          infoCount.textContent = count; 
                          selectedCategory.textContent = categoryText; 
                      });
                  });
              });
            </script>

            <!-- Customers Card -->
            <div class="col-xxl-4 col-xl-12">

              <div class="card info-card customers-card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start"><h6>Filter</h6></li>
                    <li><a class="dropdown-item" href="{{ route('admin.dashboard', ['filter' => 'today']) }}">Today</a></li>

                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Messages </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6>{{ $totalMessages }}</h6>
                    </div>
                  </div>
                </div>
              </div>


            </div><!-- End Customers Card -->

            <!-- Visitor Reports -->
            <div class="col-12">
              <div class="card">

                <div class="card-body">
                  <h5 class="card-title">Visitors</h5>

                  <!-- Line Chart -->
                  <div id="visitorChart"></div>

                  <script>
                    document.addEventListener("DOMContentLoaded", () => {
                      // Blade data
                      const yearCount = {{ $yearCount ?? 0 }};
                      const last7Days = @json($last7Days); // e.g. ["2025-10-24","2025-10-25",...]
                      const last7Counts = @json($last7Counts); // e.g. [10,15,7,20,5,11,18]

                      // Initialize chart
                      const chart = new ApexCharts(document.querySelector("#visitorChart"), {
                        series: [{
                          name: 'Visitors',
                          data: last7Counts
                        }],
                        chart: {
                          height: 350,
                          type: 'area',
                          toolbar: { show: false }
                        },
                        markers: { size: 4 },
                        colors: ['#4154f1'],
                        fill: {
                          type: "gradient",
                          gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.3,
                            opacityTo: 0.4,
                            stops: [0, 90, 100]
                          }
                        },
                        dataLabels: { enabled: false },
                        stroke: { curve: 'smooth', width: 2 },
                        xaxis: {
                          type: 'datetime',
                          categories: last7Days
                        },
                        tooltip: {
                          x: { format: 'dd/MM/yy' }
                        }
                      });
                      chart.render();
                    });
                  </script>
                  <!-- End Line Chart -->
                </div>

              </div>
            </div><!-- End Visitor Reports -->


            

            <!-- Top Selling -->
            <div class="col-12">
              <div class="card top-selling overflow-auto">

                <div class="card-body pb-0">
                  <h5 class="card-title">Visitor</h5>

                  <table class="table table-borderless">
                    <thead>
                      <tr>
                        <th scope="col">IP Address</th>
                        <th scope="col">Country</th>
                        <th scope="col">Browser</th>
                        <th scope="col">Device</th>
                        <th scope="col">Session</th>
                        <th scope="col">Visited At</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($visitors as $visitor)
                      <tr>
                          <td>{{ $visitor->ip_address }}</td>
                          <td>{{ $visitor->country }}</td>
                          <td>{{ $visitor->browser }}</td>
                          <td>{{ $visitor->device }}</td>
                          <td>{{ $visitor->session_id }}</td>
                          <td>{{ $visitor->visit_date }}</td>
                      </tr>
                      @endforeach
                      
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Top Selling -->

          </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Quick Action</h5>

                    <div class="q-action">
                        <div class="qa-grid">

                            <!-- CARD -->
                            <a href="/admin/solutions/create" class="qa-card">
                                <div class="qa-icon">
                                    <i class="bi bi-plus-lg"></i>
                                </div>
                                <div>
                                    <h6>New Solution</h6>
                                    <p>Create a new solution </p>
                                </div>
                            </a>

                            <!-- CARD -->
                            <a href="/admin/solutions" class="qa-card">
                                <div class="qa-icon">
                                    <i class="bi bi-box"></i>
                                </div>
                                <div>
                                    <h6>Manage Solutions</h6>
                                    <p>Edit all solutions</p>
                                </div>
                            </a>

                            <!-- CARD -->
                            <a href="/admin/pages/create" class="qa-card">
                                <div class="qa-icon">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div>
                                    <h6>Custom Page</h6>
                                    <p>Add new custom page</p>
                                </div>
                            </a>

                            <!-- CARD -->
                            <a href="/" target="_blank" class="qa-card">
                                <div class="qa-icon">
                                    <i class="bi bi-bar-chart"></i>
                                </div>
                                <div>
                                    <h6>View Website</h6>
                                    <p>See the live platform</p>
                                </div>
                            </a>

                        </div>
                    </div>
                </div>
            </div>

          <!-- Recent Activity -->
          <div class="card">

            <div class="card-body">
              <h5 class="card-title">Recent Message</h5>

              <div class="activity">
                @foreach ( $mailReceived as $contact )
                  <div class="activity-item d-flex">
                    <div class="activite-label">{{ \Carbon\Carbon::parse($contact->created_at)->diffForHumans(now(), \Carbon\CarbonInterface::DIFF_ABSOLUTE) }}</div>
                    <i class='bi bi-circle-fill activity-badge text-info align-self-start'></i>
                    <div class="activity-content">
                      <a href="/admin/contacts/{{ $contact->id }}" class="text-dark">New Message From <span class="fw-bold text-dark">{{ $contact->full_name }}</span></a>
                    </div>
                  </div><!-- End activity item-->
                @endforeach
              </div>

            </div>
          </div><!-- End Recent Activity -->

          <!-- News & Updates Traffic -->
          <div class="card">
          

            <div class="card-body pb-0">
              <h5 class="card-title">Solutions</h5>

              <div class="news">
                @php
                    $str = Illuminate\Support\Str::class;

                    $latestSolutions = \App\Models\Solutions::where('status', 'active')
                                        ->latest('created_at')
                                        ->take(5)
                                        ->get();


                @endphp

                @foreach ($latestSolutions as $solutions)
                <div class="post-item clearfix">
                  <img src="{{ \App\Support\Destination::image($solutions->logo_path) ?? '/favicon.ico' }}" alt="{{ $solutions->name}}" style="width: 70px;">
                  <h4><a href="/admin/solutions/{{ $solutions->id }}/edit">{{ \Illuminate\Support\Str::words(strip_tags($solutions->name), 6, '...') }}</a></h4>
                  <p>{{ \Illuminate\Support\Str::words(strip_tags($solutions->overview), 10, '...') }}</p>
                </div>
                @endforeach
              </div><!-- End sidebar recent posts-->

            </div>
          </div><!-- End News & Updates -->

        </div><!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->

</x-admin-layout>