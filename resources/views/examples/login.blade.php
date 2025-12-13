<x-oneui::layouts.simple title="Login">
	<x-oneui::auth-card
			title="Sign In"
			description="Welcome, please login."
			optionText="New Account"
			optionUrl="{{ url('/register') }}"
			optionIcon="fa fa-user-plus"
	>
		<form class="js-validation-signin" action="{{ route('example.dashboard.index') }}" method="GET">
			@csrf
			<div class="py-3">
				<x-oneui::forms.input
						name="login-username"
						placeholder="Username"
						class="form-control-lg form-control-alt"
						required=""/>

				<x-oneui::forms.input
						type="password"
						name="login-password"
						placeholder="Password"
						class="form-control-lg form-control-alt"
						required=""/>

				<div class="mb-4">
					<x-oneui::forms.checkbox
							name="login-remember"
							label="Remember Me"
					/>
				</div>
			</div>
			<div class="row mb-4">
				<div class="col-md-6 col-xl-5">
					<button type="submit" class="btn w-100 btn-alt-primary">
						<i class="fa fa-fw fa-sign-in-alt me-1 opacity-50"></i> Sign In
					</button>
				</div>
			</div>
		</form>
	</x-oneui::auth-card>

	@push('js_after')
		<script src="{{ asset('assets/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
		<script>
            One.helpersOnLoad(['jq-validation']);
		</script>
	@endpush
</x-oneui::layouts.simple>
