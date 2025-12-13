<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="remember-theme">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>{{ $title ?? config('app.name', 'OneUI') }}</title>

    <meta name="description" content="{{ $description ?? '' }}">
    <meta name="author" content="{{ $author ?? '' }}">
    <meta name="robots" content="{{ $robots ?? 'noindex, nofollow' }}">

    <!-- Open Graph Meta -->
    <meta property="og:title" content="{{ $title ?? config('app.name', 'OneUI') }}">
    <meta property="og:site_name" content="{{ config('app.name', 'OneUI') }}">
    <meta property="og:description" content="{{ $description ?? '' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? '' }}">

    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('assets/media/favicons/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/media/favicons/favicon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/media/favicons/apple-touch-icon-180x180.png') }}">

    <!-- Stylesheets -->
    {{ $css_before ?? '' }}
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/css/oneui.min.css') }}">
    {{ $css_after ?? '' }}

    <!-- Scripts -->
    <script src="{{ asset('assets/js/setTheme.js') }}"></script>
  </head>

  <body>
    <!-- Page Container -->
    <div id="page-container">

      <!-- Main Container -->
      <main id="main-container">
        {{ $slot }}
      </main>
      <!-- END Main Container -->

    </div>
    <!-- END Page Container -->

    <!-- OneUI Core JS -->
    <script src="{{ asset('assets/js/oneui.app.min.js') }}"></script>
    <script src="{{ asset('assets/js/lib/jquery.min.js') }}"></script>
    
    {{ $js_after ?? '' }}
  </body>
</html>
