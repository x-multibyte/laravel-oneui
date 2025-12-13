@props([
    'type' => 'checkbox', // checkbox or radio
    'name',
    'id' => null,
    'value' => '',
    'checked' => false,
    'disabled' => false,
])

@php
    $id = $id ?? $type . '-block-' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'form-check form-block']) }}>
    <input 
        class="form-check-input" 
        type="{{ $type }}" 
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @if($checked) checked @endif
        @if($disabled) disabled @endif
    />
    <label class="form-check-label" for="{{ $id }}">
        {{ $slot }}
    </label>
</div>
