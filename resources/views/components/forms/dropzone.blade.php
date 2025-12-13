@props([
    'action', // URL to handle upload
    'id' => null,
])

@php
    $id = $id ?? 'dropzone-' . uniqid();
@endphp

<div class="block block-rounded">
    <div class="block-content block-content-full">
        <form class="dropzone" action="{{ $action }}" id="{{ $id }}" {{ $attributes }}>
            @csrf
        </form>
    </div>
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/dropzone/min/dropzone.min.css') }}">
    @endpush
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/dropzone/min/dropzone.min.js') }}"></script>
    @endpush
@endonce
