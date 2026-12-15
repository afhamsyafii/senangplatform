<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $company = \App\Models\CompanyDetail::firstOrNew();
    @endphp
    <title>{{ $company->brand_name }}</title>
    <meta name="description" content="{{ $company->meta_description }}" />
    <meta name="keywords" content="{{ $company->meta_keywords }}" />
    <meta name="author" content="Gold-Cheers Holding (M) Sdn Bhd">

    <link href="{{ \App\Support\Destination::image($company->favicon_path) ?? '/favicon.ico' }}" rel="icon">
    <link href="{{ \App\Support\Destination::image($company->favicon_path) ?? '/favicon.ico' }}" rel="apple-touch-icon">

    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
      @if($company->logo_path)
      <img src="{{ \App\Support\Destination::image($company->logo_path) ?? '/favicon.ico' }}" alt="Digital@GC" class="footer-logo" href="/">
      @endif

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
                        <li><a @if($link = \App\Support\Destination::link($child->url)) href="{{ $link }}" @endif>{{ $child->item_name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @else
                  <div class="footer-links">
                    <ul>
                      <li><a @if($link = \App\Support\Destination::link($menuItem->url)) href="{{ $link }}" @endif>{{ $menuItem->item_name }}</a></li>
                    </ul>
                  </div>
                @endif
            @endforeach
    @endif

  </div>

  <!-- Bottom Footer -->
  <div class="footer-bottom">
    <p>© Copyright <strong>Gold-Cheers Holding (M) Sdn. Bhd. (167649-P)</strong>. {{ now()->year }}. All Rights Reserved</p>

    <div class="footer-social">
      <a @if($link = \App\Support\Destination::link($company->tiktok)) href="{{ $link }}" @endif target="_blank" rel="noopener noreferrer"><i class="bi bi-tiktok"></i></a>
      <a @if($link = \App\Support\Destination::link($company->facebook)) href="{{ $link }}" @endif target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
      <a @if($link = \App\Support\Destination::link($company->instagram)) href="{{ $link }}" @endif target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
      <a @if($link = \App\Support\Destination::link($company->youtube)) href="{{ $link }}" @endif target="_blank" rel="noopener noreferrer"><i class="bi bi-youtube"></i></a>
    </div>
  </div>

</footer>

<dialog id="tutorial" aria-label="{{ __('Video tutorial') }}">
    <form method="dialog"><button>{{ __('Close video') }}</button></form>
    <div data-player></div>
</dialog>
</body>
</html>
