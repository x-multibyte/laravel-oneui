@props([
    'size' => null,  // sm, lg
    'active' => false,
    'disabled' => false,
    'label' => null,
])

@php
    $classes = 'page-item';
    
    if ($active) {
        $classes .= ' active';
    }
    
    if ($disabled) {
        $classes .= ' disabled';
    }
@endphp

<li {{ $attributes->merge(['class' => $classes]) }}>
    @if($disabled)
        <span class="page-link{{ $size ? ' page-link-' . $size : '' }}">
            {{ $label ?? $slot }}
        </span>
    @else
        <a class="page-link{{ $size ? ' page-link-' . $size : '' }}" {{ $attributes->only(['href', 'aria-label']) }}>
            {{ $label ?? $slot }}
        </a>
    @endif
</li>
