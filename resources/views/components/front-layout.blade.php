<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @php
        $company = \App\Models\CompanyDetail::first();
    @endphp
    <title>{{ $company->brand_name }}</title>
    <meta name="description" content="{{ $company->meta_description }}" />
    <meta name="keywords" content="{{ $company->meta_keywords }}" />
    <meta name="author" content="Gold-Cheers Holding (M) Sdn Bhd">

    <link href="{{ asset('storage/' . $company->favicon_path) }}" rel="icon">
    <link href="{{ asset('storage/' . $company->favicon_path) }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
     
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&display=swap">
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <script src="https://www.google.com/recaptcha/enterprise.js?render=6LcFy6AsAAAAAEFi5kw7D6mI7dKIMZiczyQ9SeRp"></script>
  <!-- Your code -->

  <!-- Vendor CSS Files -->
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">    
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/simple-datatables/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">


    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js' ,'resources/js/admin.js'])
    
</head>
<body>
    {{ $slot}}


@php
  // Get the footer menu
    $footerMenu = \App\Models\Menu::where('location_name', 'footer')
                    ->where('visibility', 1)
                    ->first();
@endphp

<footer class="footer">
  <div class="footer-container">

    <!-- Left Column -->
    <div class="footer-about">
      <img src="{{ asset('storage/' . ($company->logo_path ?? 'default-logo.png')) }}" alt="Digital@GC" class="footer-logo" href="/">

      <p>
        {{ $company->address }}
      </p>

      <p class="mt-3"><strong>Phone:</strong> {{ $company->phone }}</p>
      <p class="mt-1"><strong>Email:</strong> {{ $company->email }}</p>
    </div>

    @if($footerMenu)
            @foreach($footerMenu->items()->whereNull('parent_id')->where('visibility', 1)->orderBy('sort_order')->get() as $menuItem)
                @php
                    $visibleChildren = $menuItem->children()->where('visibility', 1)->orderBy('sort_order')->get();
                @endphp

                @if($visibleChildren->count())
                  <div class="footer-links">
                    <h4>{{ $menuItem->item_name }}</h4>
                    <ul>
                      @foreach($visibleChildren as $child)
                        <li><a href="{{ $child->url ?? '#' }}">{{ $child->item_name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @else
                  <div class="footer-links">
                    <ul>
                      <li><a href="{{ $menuItem->url ?? '#' }}">{{ $menuItem->item_name }}</a></li>
                    </ul>
                  </div>
                @endif
            @endforeach
    @endif

  </div>

  <!-- Bottom Footer -->
  <div class="footer-bottom">
    <p>© Copyright <strong>Gold-Cheers Holding (M) Sdn. Bhd. (167649-P)</strong>. <script>document.write(new Date().getFullYear())</script>. All Rights Reserved</p>

    <div class="footer-social">
      <a href="{{ $company->tiktok }}" target="_blank"><i class="bi bi-tiktok"></i></a> 
      <a href="{{ $company->facebook }}" target="_blank"><i class="bi bi-facebook"></i></a> 
      <a href="{{ $company->instagram }}" target="_blank"><i class="bi bi-instagram"></i></a> 
      <a href="{{ $company->youtube }}" target="_blank"><i class="bi bi-youtube"></i></a> 
    </div>
  </div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script src="{{ asset('vendor/aos/aos.js') }}"></script

</body>
</html>