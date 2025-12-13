<x-oneui::page-simple title="Register">
	<x-oneui::auth-card
			title="Create Account"
			description="Please fill the following details to create a new account."
			optionText="Sign In"
			optionUrl="{{ url('/login') }}"
			optionIcon="fa fa-sign-in-alt"
	>
		<form class="js-validation-signup" action="{{ route('example.dashboard.index') }}" method="POST">
			<div class="py-3">
				<x-oneui::forms.input type="text" name="signup-username" placeholder="Username" class="form-control-lg form-control-alt" required=""/>
				<x-oneui::forms.input type="email" name="signup-email" placeholder="Email" class="form-control-lg form-control-alt" required=""/>
				<x-oneui::forms.input type="password" name="signup-password" placeholder="Password" class="form-control-lg form-control-alt" required=""/>
				<x-oneui::forms.input type="password" name="signup-password-confirm" placeholder="Confirm Password" class="form-control-lg form-control-alt" required=""/>
				<div class="mb-4">
					<x-oneui::forms.checkbox name="signup-terms" label="I agree to Terms & Conditions" required=""/>
				</div>
			</div>
			<div class="row mb-4">
				<div class="col-md-6 col-xl-5">
					<button type="submit" class="btn w-100 btn-alt-success">Sign Up</button>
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
</x-oneui::page-simple>
