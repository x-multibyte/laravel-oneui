@props([
    'name',
    'value' => '',
    'label' => '',
    'placeholder' => 'Y-m-d',
    'id' => null,
    'enableTime' => false,
    'dateFormat' => 'Y-m-d',
    'required' => false,
    'disabled' => false,
])

@php
    $id = $id ?? 'date-' . uniqid();
    $finalFormat = $enableTime ? 'Y-m-d H:i' : $dateFormat;
@endphp

<div class="mb-4">
    @if($label)
        <label class="form-label" for="{{ $id }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    <input type="text" 
           class="js-flatpickr form-control @error($name) is-invalid @enderror" 
           id="{{ $id }}" 
           name="{{ $name }}" 
           placeholder="{{ $placeholder }}" 
           value="{{ old($name, $value) }}"
           data-enable-time="{{ $enableTime ? 'true' : 'false' }}"
           data-date-format="{{ $finalFormat }}"
           @if($required) required @endif
           @if($disabled) disabled @endif
           {{ $attributes }}
    >
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/flatpickr/flatpickr.min.css') }}">
    @endpush
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/flatpickr/flatpickr.min.js') }}"></script>
        <script>One.helpersOnLoad(['js-flatpickr']);</script>
    @endpush
@endonce
