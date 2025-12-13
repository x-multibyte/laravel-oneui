@use(XMultibyte\OneUI\OneUI)
@use(XMultibyte\OneUI\Sidebar)

@props([
    'sidebar' => app(Sidebar::class),
    'miniNav' => null, // Deprecated prop, kept for compatibility if passed, but ignored in new implementation preference
])
<nav id="sidebar" {{ $attributes->merge(['aria-label' => 'Main Navigation'])  }}>

    @if($sidebar->isMiniNavEnabled())
        <x-oneui::sidebar-mini-nav
            :logo_url="config('oneui.sidebar.logo_url')"
            :logo_text="config('oneui.sidebar.logo_text_mini')"
            :main_nav="$sidebar->getMiniNavMainItems()"
            :user_nav="$sidebar->getMiniNavUserItems()"
        />
    @endif

	{{-- Side Header --}}
	<div class="content-header">
		{{-- Logo --}}
        <x-oneui::sidebar-logo
            :text="config('oneui.sidebar.logo_text')"
            :text_mini="config('oneui.sidebar.logo_text_mini')"
            :url="config('oneui.sidebar.logo_url')"
        />
		{{-- END Logo --}}

		{{-- Sidebar Options Dropdown --}}
		<div class="d-flex align-items-center gap-1">

            <x-oneui::sidebar-options-dropdown />

			{{-- Close Sidebar-Mobile-Screen --}}
			<a class="d-lg-none btn btn-sm btn-alt-secondary ms-1" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
				<i class="fa fa-fw fa-times"></i>
			</a>
			{{-- End Close Sidebar-Mobile-Screen --}}
		</div>
		{{-- End Sidebar Options Dropdown --}}

	</div>
	{{-- END Side Header --}}

	{{-- Sidebar Items --}}
	<div class="js-sidebar-scroll">
		<div class="content-side">
			{{ $slot }}
		</div>
	</div>
	{{-- END Sidebar Items --}}
</nav>
