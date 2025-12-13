@props([
    'full' => false,  // full width content  
    'narrow' => false,  // narrow content
    'boxed' => false,  // boxed content
])

@php
    $classes = 'content';
    
    if ($narrow) {
        // Will be applied via page-container: main-content-narrow
    } elseif ($boxed) {
        // Will be applied via page-container: main-content-boxed
    }
    
    if ($full) {
        $classes .= ' content-full';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
