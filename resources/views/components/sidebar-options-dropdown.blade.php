@if(config('oneui.sidebar.dark_mode_dropdown', false))
	<div class="dropdown">
		<button type="button" class="btn btn-sm btn-alt-secondary" id="sidebar-dark-mode-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa fa-fw fa-moon" data-dark-mode-icon=""></i>
		</button>
		<div class="dropdown-menu dropdown-menu-end smini-hide border-0" aria-labelledby="sidebar-dark-mode-dropdown">
			<button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout" data-action="dark_mode_off" data-dark-mode="off">
				<i class="far fa-sun fa-fw opacity-50"></i>
				<span class="fs-sm fw-medium">Light</span>
			</button>
			<button type="button" class="dropdown-item d-flex align-items-center gap-2 active" data-toggle="layout" data-action="dark_mode_on" data-dark-mode="on">
				<i class="far fa-moon fa-fw opacity-50"></i>
				<span class="fs-sm fw-medium">Dark</span>
			</button>
			<button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout" data-action="dark_mode_system" data-dark-mode="system">
				<i class="fa fa-desktop fa-fw opacity-50"></i>
				<span class="fs-sm fw-medium">System</span>
			</button>
		</div>
	</div>
@endif

@if(config('oneui.sidebar.theme_dropdown', false))

	<div class="dropdown">

		<button type="button" class="btn btn-sm btn-alt-secondary" id="sidebar-themes-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa fa-fw fa-brush"></i>
		</button>

		<div class="dropdown-menu dropdown-menu-end fs-sm smini-hide border-0" aria-labelledby="sidebar-themes-dropdown">
			<!-- Color Themes -->
			<!-- Layout API, functionality initialized in Template._uiHandleTheme() -->
			<button class="dropdown-item d-flex align-items-center justify-content-between fw-medium active" data-toggle="theme" data-theme="default">
				<span>Default</span>
				<i class="fa fa-circle text-default"></i>
			</button>
			<button class="dropdown-item d-flex align-items-center justify-content-between fw-medium" data-toggle="theme" data-theme="assets/css/themes/amethyst.min.css">
				<span>Amethyst</span>
				<i class="fa fa-circle text-amethyst"></i>
			</button>
			<button class="dropdown-item d-flex align-items-center justify-content-between fw-medium" data-toggle="theme" data-theme="assets/css/themes/city.min.css">
				<span>City</span>
				<i class="fa fa-circle text-city"></i>
			</button>
			<button class="dropdown-item d-flex align-items-center justify-content-between fw-medium" data-toggle="theme" data-theme="assets/css/themes/flat.min.css">
				<span>Flat</span>
				<i class="fa fa-circle text-flat"></i>
			</button>
			<button class="dropdown-item d-flex align-items-center justify-content-between fw-medium" data-toggle="theme" data-theme="assets/css/themes/modern.min.css">
				<span>Modern</span>
				<i class="fa fa-circle text-modern"></i>
			</button>
			<button class="dropdown-item d-flex align-items-center justify-content-between fw-medium" data-toggle="theme" data-theme="assets/css/themes/smooth.min.css">
				<span>Smooth</span>
				<i class="fa fa-circle text-smooth"></i>
			</button>
			<!-- END Color Themes -->

			<div class="dropdown-divider d-dark-none"></div>

			<!-- Sidebar Styles -->
			<!-- Layout API, functionality initialized in Template._uiApiLayout() -->
			<a class="dropdown-item fw-medium d-dark-none" data-toggle="layout" data-action="sidebar_style_light" href="javascript:void(0)">
				<span>Sidebar Light</span>
			</a>
			<a class="dropdown-item fw-medium d-dark-none" data-toggle="layout" data-action="sidebar_style_dark" href="javascript:void(0)">
				<span>Sidebar Dark</span>
			</a>
			<!-- END Sidebar Styles -->

			<div class="dropdown-divider d-dark-none"></div>

			<!-- Header Styles -->
			<!-- Layout API, functionality initialized in Template._uiApiLayout() -->
			<a class="dropdown-item fw-medium d-dark-none" data-toggle="layout" data-action="header_style_light" href="javascript:void(0)">
				<span>Header Light</span>
			</a>
			<a class="dropdown-item fw-medium d-dark-none" data-toggle="layout" data-action="header_style_dark" href="javascript:void(0)">
				<span>Header Dark</span>
			</a>
			<!-- END Header Styles -->
		</div>
	</div>
@endif
