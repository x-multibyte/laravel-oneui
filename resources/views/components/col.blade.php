@props([
    'cols' => null,  // 1-12 or auto
    'sm' => null,
    'md' => null,
    'lg' => null,
    'xl' => null,
    'xxl' => null,
])

@php
    $classes = [];
    
    if ($cols) {
        $classes[] = $cols === 'auto' ? 'col-auto' : 'col-' . $cols;
    } else {
        $classes[] = 'col';
    }
    
    if ($sm) {
        $classes[] = $sm === 'auto' ? 'col-sm-auto' : 'col-sm-' . $sm;
    }
    
    if ($md) {
        $classes[] = $md === 'auto' ? 'col-md-auto' : 'col-md-' . $md;
    }
    
    if ($lg) {
        $classes[] = $lg === 'auto' ? 'col-lg-auto' : 'col-lg-' . $lg;
    }
    
    if ($xl) {
        $classes[] = $xl === 'auto' ? 'col-xl-auto' : 'col-xl-' . $xl;
    }
    
    if ($xxl) {
        $classes[] = $xxl === 'auto' ? 'col-xxl-auto' : 'col-xxl-' . $xxl;
    }
    
    $classString = implode(' ', $classes);
@endphp

<div {{ $attributes->merge(['class' => $classString]) }}>
    {{ $slot }}
</div>
