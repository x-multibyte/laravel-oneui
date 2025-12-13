<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Layout Components Demo - OneUI</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
</head>
<body>
    <x-oneui::layouts.page-container sidebar-visible="true">
        <x-oneui::layouts.header>
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2">OneUI Components</h1>
                </div>
            </div>
        </x-oneui::layouts.header>

        <x-oneui::layouts.main>
            <x-oneui::layouts.hero title="Layout Components Demo" subtitle="Testing page for layout components" />

            <x-oneui::layouts.content>
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Layout Test</h3>
                    </div>
                    <div class="block-content">
                        <p>This page demonstrates all layout components working together.</p>
                        <ul>
                            <li>Page Container ✓</li>
                            <li>Header ✓</li>
                            <li>Hero Section ✓</li>
                            <li>Main Container ✓</li>
                            <li>Content Wrapper ✓</li>
                            <li>Sidebar ✓</li>
                        </ul>
                    </div>
                </div>
            </x-oneui::layouts.content>

            <x-oneui::layouts.footer>
                <div class="content py-3">
                    <div class="text-center">
                        <small>OneUI Component Test Suite</small>
                    </div>
                </div>
            </x-oneui::layouts.footer>
        </x-oneui::layouts.main>
    </x-oneui::layouts.page-container>

    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
