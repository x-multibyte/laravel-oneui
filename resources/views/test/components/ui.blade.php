<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>UI Components Demo - OneUI</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
</head>
<body>
    <div id="page-container">
        <main id="main-container">
            <div class="content">
                <h1 class="h2 mb-4">UI Components Demo</h1>

                {{-- Buttons --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Buttons</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::button variant="primary">Primary</x-oneui::button>
                        <x-oneui::button variant="success">Success</x-oneui::button>
                        <x-oneui::button variant="danger">Danger</x-oneui::button>
                    </div>
                </div>

                {{-- Modal --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Modal</h3>
                    </div>
                    <div class="block-content">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#test-modal">
                            Open Modal
                        </button>

                        <x-oneui::modal id="test-modal" title="Test Modal">
                            <p>This is a test modal content.</p>
                        </x-oneui::modal>
                    </div>
                </div>

                {{-- Alerts --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Alerts</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::alert variant="success" dismissible>
                            Success alert!
                        </x-oneui::alert>
                        <x-oneui::alert variant="info">
                            Info alert!
                        </x-oneui::alert>
                    </div>
                </div>

                {{-- Badges --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Badges</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::badge variant="primary">Primary</x-oneui::badge>
                        <x-oneui::badge variant="success">Success</x-oneui::badge>
                        <x-oneui::badge variant="warning">Warning</x-oneui::badge>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
    <script src="{{ asset('vendor/oneui/js/plugins/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
