<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Interactive Components Demo - OneUI</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
</head>
<body>
    <div id="page-container">
        <main id="main-container">
            <div class="content">
                <h1 class="h2 mb-4">Interactive Components Demo</h1>

                {{-- Carousel --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Carousel</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::carousel fade controls>
                            <x-oneui::carousel-item active>
                                <img src="https://via.placeholder.com/800x400/3498db/fff?text=Slide+1" class="d-block w-100" alt="Slide 1">
                            </x-oneui::carousel-item>
                            <x-oneui::carousel-item>
                                <img src="https://via.placeholder.com/800x400/e74c3c/fff?text=Slide+2" class="d-block w-100" alt="Slide 2">
                            </x-oneui::carousel-item>
                            <x-oneui::carousel-item>
                                <img src="https://via.placeholder.com/800x400/2ecc71/fff?text=Slide+3" class="d-block w-100" alt="Slide 3">
                            </x-oneui::carousel-item>
                        </x-oneui::carousel>
                    </div>
                </div>

                {{-- Rating --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Rating</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::rating max="5" value="3" readonly />
                    </div>
                </div>

                {{-- Code Highlighting --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Code Syntax</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::code language="php">
&lt;?php
echo "Hello World!";
                        </x-oneui::code>
                    </div>
                </div>

                {{-- Spinner --}}
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Spinner</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::spinner />
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
