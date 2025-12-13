@props([
    'name',
    'value' => '',
    'label' => '',
    'id' => null,
    'required' => false,
])

@php
    $id = $id ?? 'editor-' . uniqid();
@endphp

<div class="mb-4">
    @if($label)
        <label class="form-label" for="{{ $id }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes }}>{!! old($name, $value) !!}</textarea>
    @error($name)
        <div class="text-danger fs-sm mt-1">{{ $message }}</div>
    @enderror
</div>

@once
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/ckeditor5-classic/build/ckeditor.js') }}"></script>
    @endpush
@endonce

@push('js_after')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor
                .create(document.querySelector('#{{ $id }}'))
                .catch(error => {
                    console.error(error);
                });
        }
    });
</script>
@endpush
