@props([
    'variant' => 'primary',  // primary, secondary, success, info, warning, danger, dark, light
    'pill' => false,
])

@php
    $classes = 'badge bg-' . $variant;
    
    if ($pill) {
        $classes .= ' rounded-pill';
    }
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
