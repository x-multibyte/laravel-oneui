@props([
    'columns' => 12,
    'gutter' => null,  // 0-5 or null for default
    'gutterX' => null,
    'gutterY' => null,
])

@php
    $classes = 'row';
    
    if ($gutter !== null) {
        $classes .= ' g-' . $gutter;
    }
    
    if ($gutterX !== null) {
        $classes .= ' gx-' . $gutterX;
    }
    
    if ($gutterY !== null) {
        $classes .= ' gy-' . $gutterY;
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
