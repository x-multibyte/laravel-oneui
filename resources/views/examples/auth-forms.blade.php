<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Authentication Forms - OneUI Laravel</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div id="page-container">
        <main id="main-container">
            <div class="bg-image" style="background-image: url('https://via.placeholder.com/1920x1080');">
                <div class="row g-0 bg-primary-dark-op">
                    <div class="hero-static col-lg-4 d-none d-lg-flex flex-column justify-content-center">
                        <div class="p-4 p-xl-5 flex-grow-1 d-flex align-items-center">
                            <div class="w-100">
                                <h1 class="h2 text-white mb-1">OneUI Laravel</h1>
                                <p class="text-white-75">Beautiful authentication forms built with Blade components</p>
                            </div>
                        </div>
                    </div>

                    <div class="hero-static col-lg-8 d-flex flex-column justify-content-center">
                        <div class="p-4 p-xl-5">
                            {{-- Login Form --}}
                            <x-oneui::block title="Sign In to Your Account" class="mb-5">
                                <form>
                                    <div class="mb-4">
                                        <x-oneui::forms.label for="login-email">Email</x-oneui::forms.label>
                                        <x-oneui::forms.input 
                                            name="email" 
                                            type="email" 
                                            placeholder="Enter your email"
                                        />
                                    </div>

                                    <div class="mb-4">
                                        <x-oneui::forms.label for="login-password">Password</x-oneui::forms.label>
                                        <x-oneui::forms.input 
                                            name="password" 
                                            type="password" 
                                            placeholder="Enter your password"
                                        />
                                    </div>

                                    <div class="mb-4">
                                        <x-oneui::forms.checkbox 
                                            name="remember" 
                                            label="Remember Me"
                                        />
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <x-oneui::button variant="primary" class="w-100">
                                                <i class="fa fa-sign-in-alt me-1"></i> Sign In
                                            </x-oneui::button>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <a href="#" class="btn btn-sm btn-alt-secondary w-100">
                                                <i class="fa fa-question-circle me-1"></i> Forgot Password?
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </x-oneui::block>

                            {{-- Register Form --}}
                            <x-oneui::block title="Create New Account">
                                <form>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <x-oneui::forms.label for="first-name" required>First Name</x-oneui::forms.label>
                                            <x-oneui::forms.input 
                                                name="first_name" 
                                                placeholder="John"
                                            />
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <x-oneui::forms.label for="last-name" required>Last Name</x-oneui::forms.label>
                                            <x-oneui::forms.input 
                                                name="last_name" 
                                                placeholder="Doe"
                                            />
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <x-oneui::forms.label for="register-email" required>Email</x-oneui::forms.label>
                                        <x-oneui::forms.input 
                                            name="email" 
                                            type="email" 
                                            placeholder="john@example.com"
                                        />
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <x-oneui::forms.label for="password" required>Password</x-oneui::forms.label>
                                            <x-oneui::forms.input 
                                                name="password" 
                                                type="password" 
                                                placeholder="Min 8 characters"
                                            />
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <x-oneui::forms.label for="password-confirm" required>Confirm Password</x-oneui::forms.label>
                                            <x-oneui::forms.input 
                                                name="password_confirmation" 
                                                type="password" 
                                                placeholder="Repeat password"
                                            />
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <x-oneui::forms.checkbox 
                                            name="terms" 
                                            label="I agree to the Terms & Conditions"
                                            required
                                        />
                                    </div>

                                    <x-oneui::button variant="success" class="w-100">
                                        <i class="fa fa-user-plus me-1"></i> Create Account
                                    </x-oneui::button>
                                </form>
                            </x-oneui::block>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
