@props([
    'alt' => false,  // Use alternative breadcrumb style
])

@php
    $classes = 'breadcrumb';
    
    if ($alt) {
        $classes .= ' breadcrumb-alt';
    }
@endphp

<nav {{ $attributes->except('class') }} aria-label="breadcrumb">
    <ol {{ $attributes->only('class')->merge(['class' => $classes]) }}>
        {{ $slot }}
    </ol>
</nav>
