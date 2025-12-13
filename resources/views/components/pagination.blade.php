@props([
    'size' => null,  // sm, lg
    'align' => null,  // center, end
])

@php
    $classes = 'pagination';
    
    if ($size) {
        $classes .= ' pagination-' . $size;
    }
    
    if ($align === 'center') {
        $classes .= ' justify-content-center';
    } elseif ($align === 'end') {
        $classes .= ' justify-content-end';
    }
@endphp

<nav {{ $attributes->except('class') }} aria-label="Page navigation">
    <ul {{ $attributes->only('class')->merge(['class' => $classes]) }}>
        {{ $slot }}
    </ul>
</nav>
