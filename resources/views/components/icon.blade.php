@props([
    'icon' => null,  // FontAwesome class
    'size' => null,  // sm, lg, 2x, 3x, 4x, 5x
    'fixedWidth' => false,
    'spin' => false,
    'pulse' => false,
])

@php
    $classes = [];
    
    if ($icon) {
        $classes[] = $icon;
    }
    
    if ($fixedWidth) {
        $classes[] = 'fa-fw';
    }
    
    if ($size) {
        if (in_array($size, ['sm', 'lg'])) {
            $classes[] = 'fa-' . $size;
        } else {
            $classes[] = 'fa-' . $size;
        }
    }
    
    if ($spin) {
        $classes[] = 'fa-spin';
    }
    
    if ($pulse) {
        $classes[] = 'fa-pulse';
    }
    
    $classString = implode(' ', $classes);
@endphp

<i {{ $attributes->merge(['class' => $classString]) }}>{{ $slot }}</i>
