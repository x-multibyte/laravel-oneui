@props([
    'id' => null,
    'toggle' => null,
    'align' => 'end',
    'size' => 'md', // sm, md, lg
    'border' => true,
])

@php
    $classes = 'dropdown-menu';
    $classes .= ' dropdown-menu-' . $align;
    
    if ($size !== 'md') {
        $classes .= ' dropdown-menu-' . $size;
    }
    
    if (!$border) {
        $classes .= ' border-0';
    }
@endphp

<div {{ $attributes->merge(['class' => 'dropdown']) }}>
    @isset($trigger)
        {{ $trigger }}
    @endisset
    
    <div {{ $attributes->only('id')->merge(['class' => $classes, 'aria-labelledby' => $toggle]) }}>
        {{ $slot }}
    </div>
</div>
