@props([
    'variant' => null,
])

@php
    $classes = [];
    if ($variant) {
        $classes[] = 'table-' . $variant;
    }
@endphp

<th {{ $attributes->merge(['class' => implode(' ', $classes)]) }}>
    {{ $slot }}
</th>
