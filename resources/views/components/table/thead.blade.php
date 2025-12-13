@props([
    'bordered' => false,
    'sm' => false,
])

@php
    $classes = [];
    if ($bordered) {
        $classes[] = 'table-bordered';
    }
    if ($sm) {
        $classes[] = 'table-sm';
    }
    $classString = implode(' ', $classes);
@endphp

<thead {{ $attributes->merge(['class' => $classString]) }}>
    {{ $slot }}
</thead>
