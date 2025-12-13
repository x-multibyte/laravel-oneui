<!doctype html>
@use('XMultibyte\OneUI\OneUI')
@props([
	'title' => config('oneui.title'),
	'description' => '',
	'author' => '',
	'robots' => 'noindex, nofollow',
	'styles' => '',
	'scripts' => '',
	'sidebar' => OneUI::sidebar(),
	'side_overlay' =>OneUI::sideOverlay(),
])
@php
	$oneui = app(OneUI::class);
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="remember-theme">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">

	<title>{{ $title ?? config('oneui.title') }}</title>

	{{-- Meta --}}
	<meta name="description" content="{{ $description ?? '' }}">
	<meta name="author" content="{{ $author ?? '' }}">
	<meta name="robots" content="{{ $robots ?? 'noindex, nofollow' }}">

	{{-- Favicons--}}
	<link rel="shortcut icon" href="{{ asset('vendor/oneui/media/favicons/favicon.png') }}">
	<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('vendor/oneui/media/favicons/favicon-192x192.png') }}">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('vendor/oneui/media/favicons/apple-touch-icon-180x180.png') }}">

	{{--  Stylesheets --}}
	<link rel="stylesheet" id="css-main" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
	{{ $styles ?? '' }}

	{{-- Scripts --}}
	<script src="{{ asset('vendor/oneui/js/setTheme.js') }}"></script>
	{{ $scripts ?? null }}
</head>

<body>
{{-- Page Container --}}
<div id="page-container" {{ $attributes->merge([ 'class' => $oneui->pageContainerClass() ]) }}>

	{{-- Side Overlay --}}
	<x-oneui::side-overlay>
		{!! $side_overlay !!}
	</x-oneui::side-overlay>
	{{-- END Side Overlay --}}

	{{-- Sidebar --}}
	<x-oneui::sidebar-container @class(['with-mini-nav' => config('oneui.sidebar.mini_nav')])>
		{!! $sidebar !!}
	</x-oneui::sidebar-container>
	{{-- END Sidebar --}}


	{{-- Header --}}
	<header id="page-header">
		<div class="content-header">
			{{-- Left Section --}}
			<div class="d-flex align-items-center">
				{{-- Toggle Sidebar --}}
				<!-- Layout API, functionality initialized in Template._uiApiLayout()-->
				<button type="button" class="btn btn-sm btn-alt-secondary me-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
					<i class="fa fa-fw fa-bars"></i>
				</button>
				{{-- END Toggle Sidebar --}}

				{{-- Open Search Section (visible on smaller screens) --}}
				{{-- Layout API, functionality initialized in Template._uiApiLayout() --}}
				<button type="button" class="btn btn-sm btn-alt-secondary d-md-none" data-toggle="layout" data-action="header_search_on">
					<i class="fa fa-fw fa-search"></i>
				</button>
				{{-- END Open Search Section --}}

				{{-- Search Form (visible on larger screens) --}}
				<form class="d-none d-md-inline-block" action="#" method="POST">
					<div class="input-group input-group-sm">
						<input type="text" class="form-control form-control-alt" placeholder="Search.." id="page-header-search-input2" name="page-header-search-input2">
						<span class="input-group-text border-0">
                  <i class="fa fa-fw fa-search"></i>
                </span>
					</div>
				</form>
				{{-- END Search Form --}}
			</div>
			{{-- END Left Section --}}

			{{-- Right Section --}}
			<div class="d-flex align-items-center">
				{{-- User Dropdown --}}
				<div class="dropdown d-inline-block ms-2">
					<button type="button" class="btn btn-sm btn-alt-secondary d-flex align-items-center" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<img class="rounded-circle" src="{{ asset('vendor/oneui/media/avatars/avatar1.png') }}" alt="Header Avatar" style="width: 21px;">
						<span class="d-none d-sm-inline-block ms-2">John</span>
						<i class="fa fa-fw fa-angle-down d-none d-sm-inline-block opacity-50 ms-1 mt-1"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0" aria-labelledby="page-header-user-dropdown">
						<div class="p-3 text-center bg-body-light border-bottom rounded-top">
							<img class="img-avatar img-avatar48 img-avatar-thumb" src="{{ asset('vendor/oneui/media/avatars/avatar1.png') }}" alt="">
							<p class="mt-2 mb-0 fw-medium">John Smith</p>
							<p class="mb-0 text-muted fs-sm fw-medium">Web Developer</p>
						</div>
						<div class="p-2">
							<a class="dropdown-item d-flex align-items-center justify-content-between" href="be_pages_generic_inbox.html">
								<span class="fs-sm fw-medium">Inbox</span>
								<span class="badge rounded-pill bg-primary ms-2">3</span>
							</a>
							<a class="dropdown-item d-flex align-items-center justify-content-between" href="be_pages_generic_profile.html">
								<span class="fs-sm fw-medium">Profile</span>
								<span class="badge rounded-pill bg-primary ms-2">1</span>
							</a>
							<a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
								<span class="fs-sm fw-medium">Settings</span>
							</a>
						</div>
						<div role="separator" class="dropdown-divider m-0"></div>
						<div class="p-2">
							<a class="dropdown-item d-flex align-items-center justify-content-between" href="op_auth_lock.html">
								<span class="fs-sm fw-medium">Lock Account</span>
							</a>
							<a class="dropdown-item d-flex align-items-center justify-content-between" href="op_auth_signin.html">
								<span class="fs-sm fw-medium">Log Out</span>
							</a>
						</div>
					</div>
				</div>
				{{-- END User Dropdown --}}

				{{-- Notifications Dropdown --}}
				<div class="dropdown d-inline-block ms-2">
					<button type="button" class="btn btn-sm btn-alt-secondary" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-fw fa-bell"></i>
						<span class="text-primary">•</span>
					</button>
					<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0 border-0 fs-sm" aria-labelledby="page-header-notifications-dropdown">
						<div class="p-2 bg-body-light border-bottom text-center rounded-top">
							<h5 class="dropdown-header text-uppercase">Notifications</h5>
						</div>
						<ul class="nav-items mb-0">
							<li>
								<a class="text-dark d-flex py-2" href="javascript:void(0)">
									<div class="flex-shrink-0 me-2 ms-3">
										<i class="fa fa-fw fa-check-circle text-success"></i>
									</div>
									<div class="flex-grow-1 pe-2">
										<div class="fw-semibold">You have a new follower</div>
										<span class="fw-medium text-muted">15 min ago</span>
									</div>
								</a>
							</li>
							<li>
								<a class="text-dark d-flex py-2" href="javascript:void(0)">
									<div class="flex-shrink-0 me-2 ms-3">
										<i class="fa fa-fw fa-plus-circle text-primary"></i>
									</div>
									<div class="flex-grow-1 pe-2">
										<div class="fw-semibold">1 new sale, keep it up</div>
										<span class="fw-medium text-muted">22 min ago</span>
									</div>
								</a>
							</li>
							<li>
								<a class="text-dark d-flex py-2" href="javascript:void(0)">
									<div class="flex-shrink-0 me-2 ms-3">
										<i class="fa fa-fw fa-times-circle text-danger"></i>
									</div>
									<div class="flex-grow-1 pe-2">
										<div class="fw-semibold">Update failed, restart server</div>
										<span class="fw-medium text-muted">26 min ago</span>
									</div>
								</a>
							</li>
							<li>
								<a class="text-dark d-flex py-2" href="javascript:void(0)">
									<div class="flex-shrink-0 me-2 ms-3">
										<i class="fa fa-fw fa-plus-circle text-primary"></i>
									</div>
									<div class="flex-grow-1 pe-2">
										<div class="fw-semibold">2 new sales, keep it up</div>
										<span class="fw-medium text-muted">33 min ago</span>
									</div>
								</a>
							</li>
							<li>
								<a class="text-dark d-flex py-2" href="javascript:void(0)">
									<div class="flex-shrink-0 me-2 ms-3">
										<i class="fa fa-fw fa-user-plus text-success"></i>
									</div>
									<div class="flex-grow-1 pe-2">
										<div class="fw-semibold">You have a new subscriber</div>
										<span class="fw-medium text-muted">41 min ago</span>
									</div>
								</a>
							</li>
							<li>
								<a class="text-dark d-flex py-2" href="javascript:void(0)">
									<div class="flex-shrink-0 me-2 ms-3">
										<i class="fa fa-fw fa-check-circle text-success"></i>
									</div>
									<div class="flex-grow-1 pe-2">
										<div class="fw-semibold">You have a new follower</div>
										<span class="fw-medium text-muted">42 min ago</span>
									</div>
								</a>
							</li>
						</ul>
						<div class="p-2 border-top text-center">
							<a class="d-inline-block fw-medium" href="javascript:void(0)">
								<i class="fa fa-fw fa-arrow-down me-1 opacity-50"></i> Load More..
							</a>
						</div>
					</div>
				</div>
				{{-- END Notifications Dropdown --}}

				{{-- Toggle Side Overlay --}}
				{{-- Layout API, functionality initialized in Template._uiApiLayout() --}}
				<button type="button" class="btn btn-sm btn-alt-secondary ms-2" data-toggle="layout" data-action="side_overlay_toggle">
					<i class="fa fa-fw fa-list-ul fa-flip-horizontal"></i>
				</button>
				{{-- END Toggle Side Overlay --}}
			</div>
			{{-- END Right Section --}}
		</div>
	</header>
	{{-- END Header --}}

	{{-- Main Container --}}
	<x-oneui::main-container>
		<x-slot:content>{{ $slot }}</x-slot:content>
	</x-oneui::main-container>
	{{-- END Main Container --}}

	{{-- Footer --}}
	{!! OneUI::pageFooter() !!}
	{{-- END Footer --}}
</div>
{{-- END Page Container --}}

{{-- OneUI Core JS --}}
<script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
{{ $javascript ?? '' }}
</body>
</html>
