@props([
    'variant' => null,
])

@php
    $classes = [];
    if ($variant) {
        $classes[] = 'table-' . $variant;
    }
@endphp

<td {{ $attributes->merge(['class' => implode(' ', $classes)]) }}>
    {{ $slot }}
</td>
