@props([
    'title' => config('app.name', 'OneUI'),
    'description' => '',
    'author' => '',
    'javascript'=> null,
    'robots' => 'noindex, nofollow',
    'ogImage' => ''
 ])
		<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="remember-theme">
<head>
	<meta charset="{{ config('app.charset', 'utf-8') }}">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<title>{{ $title }}</title>
	@if($description)
		<meta name="description" content="{{ $description }}">
	@endif
	@if($author)
		<meta name="author" content="{{ $author }}">
	@endif
	@if($keywords)
		<meta name="keywords" content="{{ $keywords }}">
	@endif
	@if($robots)
		<meta name="robots" content="{{ $robots }}">
	@endif

	<!-- Open Graph Meta -->
	<meta property="og:title" content="{{ $title }}">
	<meta property="og:site_name" content="{{ $title }}">
	<meta property="og:description" content="{{ $description }}">
	<meta property="og:type" content="website">
	<meta property="og:url" content="{{ url()->current() }}">
	<meta property="og:image" content="{{ $ogImage ?? '' }}">

	<!-- Icons -->
	<link rel="shortcut icon" href="{{ oneui_asset('/media/favicons/favicon.png') }}">
	<link rel="icon" type="image/png" sizes="192x192" href="{{ oneui_asset('/media/favicons/favicon-192x192.png') }}">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ oneui_asset('/media/favicons/apple-touch-icon-180x180.png') }}">

	<!-- Stylesheets -->
	{{ $css_before ?? '' }}
	<link rel="stylesheet" id="css-main" href="{{ oneui_asset('/css/oneui.min.css') }}">
	{{ $css_after ?? '' }}

	<!-- Scripts -->
	<script src="{{ oneui_asset('/js/setTheme.js') }}"></script>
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
<script src="{{ oneui_asset('/js/oneui.app.min.js') }}"></script>
<script src="{{ oneui_asset('/js/lib/jquery.min.js') }}"></script>
{{ $javascript }}
</body>
</html>
