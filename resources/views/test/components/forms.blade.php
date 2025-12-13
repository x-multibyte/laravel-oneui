<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Form Components Demo - OneUI</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
</head>
<body>
    <div id="page-container">
        <main id="main-container">
            <div class="content">
                <h1 class="h2 mb-4">Form Components Demo</h1>

                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Form Elements</h3>
                    </div>
                    <div class="block-content">
                        <form>
                            {{-- Input Component --}}
                            <div class="mb-4">
                                <x-oneui::forms.label for="email" required>Email</x-oneui::forms.label>
                                <x-oneui::forms.input name="email" type="email" placeholder="test@example.com" />
                            </div>

                            {{-- Switch Component --}}
                            <div class="mb-4">
                                <x-oneui::forms.switch name="notifications" label="Enable notifications" />
                            </div>

                            {{-- Checkbox --}}
                            <div class="mb-4">
                                <x-oneui::forms.checkbox name="terms" label="I agree to terms" />
                            </div>

                            {{-- File Input --}}
                            <div class="mb-4">
                                <x-oneui::forms.label for="photo">Photo</x-oneui::forms.label>
                                <x-oneui::forms.file name="photo" accept="image/*" />
                            </div>

                            {{-- Floating Label --}}
                            <div class="mb-4">
                                <x-oneui::forms.floating>
                                    <x-oneui::forms.input id="floating-name" placeholder="John Doe" />
                                    <x-oneui::forms.label for="floating-name">Floating Name</x-oneui::forms.label>
                                </x-oneui::forms.floating>
                            </div>

                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
