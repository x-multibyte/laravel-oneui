@props([
    'title' => 'Alert',
    'subtitle' => '',
    'icon' => 'info', // success, error, warning, info, question
    'confirmText' => 'OK',
    'cancelText' => 'Cancel',
    'showCancel' => false,
    'html' => false,
])

@php
    $uniqueId = 'swal-trigger-' . Str::random(8);
@endphp

<div {{ $attributes->merge(['class' => 'd-inline-block']) }} id="{{ $uniqueId }}">
    {{ $slot }}
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('js/plugins/sweetalert2/sweetalert2.min.css') }}">
    @endpush
    @push('js')
        <script src="{{ asset('js/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    @endpush
@endonce

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trigger = document.getElementById('{{ $uniqueId }}');
        if (trigger) {
            trigger.addEventListener('click', () => {
                Swal.fire({
                    title: '{{ $title }}',
                    text: '{{ $subtitle }}',
                    icon: '{{ $icon }}',
                    showCancelButton: {{ $showCancel ? 'true' : 'false' }},
                    confirmButtonText: '{{ $confirmText }}',
                    cancelButtonText: '{{ $cancelText }}',
                    html: {{ $html ? 'true' : 'false' }},
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary m-1',
                        cancelButton: 'btn btn-danger m-1',
                        input: 'form-control'
                    }
                });
            });
        }
    });
</script>
@endpush
