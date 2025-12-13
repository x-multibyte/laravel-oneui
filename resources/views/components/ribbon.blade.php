@props([
    'variant' => 'primary',
    'position' => 'top-left', // top-left, top-right, bottom-left, bottom-right
])

@php
    $classes = ['ribbon', 'ribbon-' . $variant];
    $positionClasses = [
        'top-left' => 'ribbon-left',
        'top-right' => 'ribbon-right',
        'bottom-left' => 'ribbon-bottom ribbon-left',
        'bottom-right' => 'ribbon-bottom ribbon-right',
    ];
    
    if (isset($positionClasses[$position])) {
        $classes[] = $positionClasses[$position];
    }
@endphp

<div {{ $attributes->merge(['class' => implode(' ', $classes)]) }}>
    <div class="ribbon-box">
        {{ $slot }}
    </div>
</div>
