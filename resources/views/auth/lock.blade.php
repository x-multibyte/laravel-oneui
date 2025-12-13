<x-oneui::layouts.simple title="Lock Screen">
    <div class="bg-image" style="background-image: url('{{ asset('assets/media/photos/photo14@2x.jpg') }}');">
        <div class="hero-static d-flex align-items-center bg-primary-dark-op">
            <x-oneui::auth-card 
                title="Account Locked" 
                description="user@example.com"
                optionUrl="{{ url('/login') }}"
                optionIcon="fa fa-sign-in-alt"
                optionText=""
            >
                <div class="text-center mb-4">
                    <img class="img-avatar img-avatar96" src="{{ asset('assets/media/avatars/avatar10.jpg') }}" alt="">
                </div>
                
                <form class="js-validation-lock" action="be_pages_auth_all.html" method="POST">
                    <div class="mb-4">
                        <x-oneui::forms.input 
                            type="password"
                            name="lock-password" 
                            placeholder="Password.." 
                            class="form-control-lg form-control-alt" 
                            required 
                        />
                    </div>
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-6 col-xl-5">
                            <button type="submit" class="btn w-100 btn-alt-success">
                                <i class="fa fa-fw fa-lock-open me-1 opacity-50"></i> Unlock
                            </button>
                        </div>
                    </div>
                </form>
            </x-oneui::auth-card>
        </div>
    </div>

    @push('js_after')
        <script src="{{ asset('assets/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
        <script>
            One.helpersOnLoad(['jq-validation']);
        </script>
    @endpush
</x-oneui::layouts.simple>
