@props([
    'name',
    'value' => '',
    'label' => '',
    'min' => 0,
    'max' => 100,
    'from' => null,
    'to' => null,
    'step' => 1,
    'grid' => true,
    'type' => 'single', // single or double
    'prefix' => '',
    'postfix' => '',
    'id' => null,
    'required' => false,
    'disabled' => false,
])

@php
    $id = $id ?? 'range-' . uniqid();
@endphp

<div class="mb-4">
    @if($label)
        <label class="form-label" for="{{ $id }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    <input type="text" 
           class="js-rangeslider form-control" 
           id="{{ $id }}" 
           name="{{ $name }}" 
           value="{{ old($name, $value) }}"
           data-type="{{ $type }}"
           data-min="{{ $min }}"
           data-max="{{ $max }}"
           data-from="{{ $from ?? '' }}"
           data-to="{{ $to ?? '' }}"
           data-step="{{ $step }}"
           data-grid="{{ $grid ? 'true' : 'false' }}"
           data-prefix="{{ $prefix }}"
           data-postfix="{{ $postfix }}"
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
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/ion-rangeslider/css/ion.rangeSlider.min.css') }}">
    @endpush
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
        <script>One.helpersOnLoad(['jq-rangeslider']);</script>
    @endpush
@endonce
