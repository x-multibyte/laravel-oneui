@props([
    'src' => null,
    'alt' => '',
    'size' => '48', // 16, 32, 48, 96, 128
    'rounded' => false,
])

@php
    $classes = ['img-avatar', 'img-avatar' . $size];
    if ($rounded) {
        $classes[] = 'rounded-circle';
    }
@endphp

<img 
    src="{{ $src }}" 
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => implode(' ', $classes)]) }}
/>
