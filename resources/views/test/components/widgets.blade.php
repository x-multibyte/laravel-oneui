<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Widget Components Demo - OneUI</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
</head>
<body>
    <div id="page-container">
        <main id="main-container">
            <div class="content">
                <h1 class="h2 mb-4">Widget Components Demo</h1>

                <div class="row">
                    {{-- Stat Widget --}}
                    <div class="col-md-6 col-xl-3">
                        <x-oneui::widgets.stat 
                            icon="fa fa-users"
                            title="Total Users"
                            value="1,234"
                            variant="primary"
                            trend="up"
                            trend-value="+12%"
                        />
                    </div>

                    {{-- Stat Widget with down trend --}}
                    <div class="col-md-6 col-xl-3">
                        <x-oneui::widgets.stat 
                            icon="fa fa-chart-line"
                            title="Sales"
                            value="523"
                            variant="success"
                            trend="down"
                            trend-value="-3%"
                        />
                    </div>

                    {{-- Tile Widget --}}
                    <div class="col-md-6 col-xl-3">
                        <x-oneui::widgets.tile 
                            href="#"
                            icon="fa fa-rocket"
                            title="Projects"
                            value="42"
                            variant="info"
                        />
                    </div>

                    {{-- Avatar --}}
                    <div class="col-md-6 col-xl-3">
                        <div class="block block-rounded text-center">
                            <div class="block-content py-4">
                                <x-oneui::avatar 
                                    src="https://via.placeholder.com/96"
                                    alt="User Avatar"
                                    size="96"
                                    rounded
                                    class="mb-2"
                                />
                                <h5 class="mb-0">John Doe</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
