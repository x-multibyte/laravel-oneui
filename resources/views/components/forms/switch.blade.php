@props([
    'name',
    'id' => null,
    'checked' => false,
    'disabled' => false,
    'inline' => false,
    'label' => null,
])

@php
    $id = $id ?? 'switch-' . uniqid();
    $classes = 'form-check form-switch';
    if ($inline) {
        $classes .= ' form-check-inline';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    <input 
        class="form-check-input" 
        type="checkbox" 
        id="{{ $id }}"
        name="{{ $name }}"
        @if($checked) checked @endif
        @if($disabled) disabled @endif
    />
    @if($label || $slot->isNotEmpty())
        <label class="form-check-label" for="{{ $id }}">
            {{ $label ?? $slot }}
        </label>
    @endif
</div>
