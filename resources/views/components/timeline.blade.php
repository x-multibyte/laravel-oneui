@props([
    'centered' => false,
    'alternating' => false, // Only applies if centered is true
])

@php
    $classes = 'timeline';
    if ($centered) {
        $classes .= ' timeline-centered';
        if ($alternating) {
            $classes .= ' timeline-alt';
        }
    }
@endphp

<ul {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</ul>
