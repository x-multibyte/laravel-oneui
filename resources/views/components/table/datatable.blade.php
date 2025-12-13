@props([
    'id' => null,
    'variant' => 'full', // full, buttons, simple, responsive, full-pagination
    'options' => [],
])

@php
    $id = $id ?? 'datatable-' . uniqid();
    
    // Map variant to OneUI standard class (optional, but good for styling hooks if any CSS relies on it)
    $variantClass = match($variant) {
        'buttons' => 'js-dataTable-buttons',
        'simple' => 'js-dataTable-simple',
        'responsive' => 'js-dataTable-responsive',
        'full-pagination' => 'js-dataTable-full-pagination',
        default => 'js-dataTable-full',
    };
    
    // Merge user options with some smart defaults or handle via JS
    $jsonOptions = json_encode($options);
@endphp

<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            {{ $title ?? 'Dynamic Table' }}
        </h3>
    </div>
    <div class="block-content block-content-full">
        <table class="table table-bordered table-striped table-vcenter {{ $variantClass }}" id="{{ $id }}">
            {{ $slot }}
        </table>
    </div>
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/datatables-responsive-bs5/css/responsive.bootstrap5.min.css') }}">
    @endpush
    @push('js_after')
        <!-- jQuery -->
        <script src="{{ asset('assets/js/lib/jquery.min.js') }}"></script>
        
        <!-- DataTables Core -->
        <script src="{{ asset('assets/js/plugins/datatables/dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons-bs5/js/buttons.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons-jszip/jszip.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons-pdfmake/pdfmake.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons-pdfmake/vfs_fonts.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons/buttons.print.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/datatables-buttons/buttons.html5.min.js') }}"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // OneUI Default Settings
                jQuery.extend(true, DataTable.defaults, {
                    language: {
                        lengthMenu: "_MENU_",
                        search: "_INPUT_",
                        searchPlaceholder: "Search..",
                        info: "Page <strong>_PAGE_</strong> of <strong>_PAGES_</strong>",
                        paginate: {
                            first: '<i class="fa fa-angle-double-left"></i>',
                            previous: '<i class="fa fa-angle-left"></i>',
                            next: '<i class="fa fa-angle-right"></i>',
                            last: '<i class="fa fa-angle-double-right"></i>',
                        },
                    },
                });

                jQuery.extend(true, DataTable.Buttons.defaults, {
                    dom: {
                        button: {
                            className: "btn btn-sm btn-primary",
                        },
                    },
                });

                // Initialize specific table
                let options = {
                    pagingType: "simple_numbers",
                    layout: {
                        topStart: {
                            pageLength: {
                                menu: [5, 10, 15, 20],
                            },
                        },
                    },
                    pageLength: 10,
                    autoWidth: false,
                };

                // Variant specific overrides
                const variant = '{{ $variant }}';
                if (variant === 'buttons') {
                     options.layout.topStart.buttons = ["copy", "excel", "csv", "pdf", "print"];
                } else if (variant === 'simple') {
                    options.layout = { topStart: null, topEnd: null };
                } else if (variant === 'responsive') {
                    options.responsive = true;
                }

                // User Overrides
                const userOptions = {!! $jsonOptions !!};
                jQuery.extend(true, options, userOptions);

                jQuery("#{{ $id }}").DataTable(options);
            });
        </script>
    @endpush
@endonce
