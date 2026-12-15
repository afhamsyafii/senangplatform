<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dashboard - DiGiTaL@GC</title>
  <meta content="" name="description">
  <meta content="" name="keywords">


  @php
    $company = \App\Models\CompanyDetail::first();
  @endphp

  <!-- Favicons -->
  <link href="{{ \App\Support\Destination::image($company->favicon_path) ?? '/favicon.ico' }}" rel="icon">
  <link href="{{ \App\Support\Destination::image($company->favicon_path) ?? '/favicon.ico' }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/simple-datatables/style.css') }}" rel="stylesheet">
  

  <!-- Template Main CSS File -->
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
  @vite([
    'resources/css/admin.css', 
    'resources/js/admin.js', 
    
    ])


  <!-- =======================================================
  * Updated: March 6 2025 
  * Author: Afham
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    @php
        $company = \App\Models\CompanyDetail::first();
    @endphp

    <div class="d-flex align-items-center justify-content-center">
        <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center">
            <img
                src="{{ \App\Support\Destination::image($company->logo_path) ?? '/favicon.ico' }}"
                alt="{{ $company->brand_name }}"
                style="max-height: 40px; width: auto;"
            >
        </a>

        <i class="bi bi-list toggle-sidebar-btn"></i>

    </div>

    

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">


        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="/" target="_blank" title="Homepage" >
            <i class="bi bi-globe"></i>
          </a>

        </li>

        


        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('storage/' . Auth::user()->file_path) }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">

            <li>
              <a class="dropdown-item d-flex align-items-center" href="/admin/profile">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            

            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item d-flex align-items-center">
                  <i class="bi bi-box-arrow-right me-2"></i>
                  <span>{{ __('Log Out') }}</span>
                </button>
              </form>
            </li>


          </ul><!-- End Profile Dropdown Items -->

          
        </li><!-- End Profile Nav -->



        

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="/admin/dashboard">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/admin/users">
          <i class="bi bi-person-circle"></i>
          <span>User</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/admin/solutions">
          <i class="bi bi-menu-button-wide"></i>
          <span>Solutions</span>
          <i class=" ms-auto"></i>
        </a>
      </li><!-- End Components Nav -->


      <li class="nav-item">
        <a class="nav-link collapsed" href="/admin/pages">
          <i class="bi bi-layout-wtf"></i><span>Custom Page</span><i class=" ms-auto"></i>
        </a>
      </li><!-- End Icons Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/admin/menus">
          <i class="bi bi-layout-wtf"></i><span>Manage Menu</span><i class=" ms-auto"></i>
        </a>
      </li><!-- End Icons Nav -->


      <li class="nav-item">
        <a class="nav-link collapsed" href="/admin/contacts">
          <i class="bi bi-chat-left-text"></i><span>Message</span><i class=" ms-auto"></i>
        </a>
      </li><!-- End Icons Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/admin/company-setting">
          <i class="bi bi-sliders"></i><span>Company Settings</span><i class=" ms-auto"></i>
        </a>
      </li><!-- End Icons Nav -->

    </ul>

  </aside><!-- End Sidebar-->

  {{ $slot }}

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
 
  <!-- Template Main JS File -->
  <script src="{{ asset('js/admin.js') }}"></script>

</body>

</html>