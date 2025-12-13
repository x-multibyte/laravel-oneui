@props([
    'variant' => null, // primary, secondary, success, danger, warning, info, light, dark, active
])

@php
    $classes = [];
    if ($variant) {
        $classes[] = 'table-' . $variant;
    }
@endphp

<tr {{ $attributes->merge(['class' => implode(' ', $classes)]) }}>
    {{ $slot }}
</tr>
