@props([
    'name',
    'value' => '',
    'label' => '',
    'id' => null,
    'required' => false,
])

@php
    $id = $id ?? 'markdown-' . uniqid();
@endphp

<div class="mb-4">
    @if($label)
        <label class="form-label" for="{{ $id }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    <!-- SimpleMDE Container -->
    <textarea class="js-simplemde" 
              id="{{ $id }}" 
              name="{{ $name }}" 
              @if($required) required @endif
              {{ $attributes }}>{!! old($name, $value) !!}</textarea>
    @error($name)
        <div class="text-danger fs-sm mt-1">{{ $message }}</div>
    @enderror
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/simplemde/simplemde.min.css') }}">
    @endpush
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/simplemde/simplemde.min.js') }}"></script>
        <script>One.helpersOnLoad(['js-simplemde']);</script>
    @endpush
@endonce
