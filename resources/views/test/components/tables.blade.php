<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Table Components Demo - OneUI</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
</head>
<body>
    <div id="page-container">
        <main id="main-container">
            <div class="content">
                <h1 class="h2 mb-4">Table Components Demo</h1>

                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Sample Table</h3>
                    </div>
                    <div class="block-content">
                        <x-oneui::table striped hover :headers="['Name', 'Email', 'Role']">
                            <x-oneui::table.tr>
                                <x-oneui::table.td>John Doe</x-oneui::table.td>
                                <x-oneui::table.td>john@example.com</x-oneui::table.td>
                                <x-oneui::table.td>Admin</x-oneui::table.td>
                            </x-oneui::table.tr>
                            <x-oneui::table.tr>
                                <x-oneui::table.td>Jane Smith</x-oneui::table.td>
                                <x-oneui::table.td>jane@example.com</x-oneui::table.td>
                                <x-oneui::table.td>User</x-oneui::table.td>
                            </x-oneui::table.tr>
                            <x-oneui::table.tr variant="success">
                                <x-oneui::table.td>Bob Johnson</x-oneui::table.td>
                                <x-oneui::table.td>bob@example.com</x-oneui::table.td>
                                <x-oneui::table.td>Pro User</x-oneui::table.td>
                            </x-oneui::table.tr>
                        </x-oneui::table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
