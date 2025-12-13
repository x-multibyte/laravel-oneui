@props([
    'active' => false,
    'disabled' => false,
])

@php
    $classes = 'breadcrumb-item';
    
    if ($active) {
        $classes .= ' active';
    }
@endphp

<li {{ $attributes->merge(['class' => $classes]) }} @if($active) aria-current="page" @endif>
    @if($disabled || $active)
        {{ $slot }}
    @else
        {{ $slot }}
    @endif
</li>
