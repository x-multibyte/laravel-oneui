@props([
    'logo_url' => 'javascript:void(0)',
    'logo_text' => '<i class="fa fa-circle-notch text-primary"></i>',
    'main_nav' => [],
    'user_nav' => [],
])

<div class="sidebar-mini-nav">
	{{-- Logo --}}
	<a href="{{ $logo_url }}" class="mini-nav-item h-header">
		{!! $logo_text !!}
	</a>
	{{-- END Logo --}}

	{{-- Mini Main Nav --}}
	<nav class="flex-grow-1 space-y-1">
		@foreach($main_nav as $main)
			<a class="mini-nav-item" href="{{ $main['url'] }}">
				<i class="{{ $main['icon'] }} fs-sm"></i>
			</a>
		@endforeach
	</nav>
	{{-- END Mini Main Nav --}}

	{{-- Mini User Nav --}}
	<nav class="space-y-1 pb-2">
		@foreach($user_nav as $user)
			<a class="mini-nav-item" href="{{ $user['url'] }}">
				<i class="{{ $user['icon'] }} fs-sm"></i>
			</a>
		@endforeach
	</nav>
	{{-- END Mini User Nav --}}
</div>
