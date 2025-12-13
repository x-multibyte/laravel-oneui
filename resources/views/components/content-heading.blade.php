@props([
    'heading' => null,
    'small' => null,
])

@php
    $classes = 'content-heading';
@endphp

<h2 {{ $attributes->merge(['class' => $classes]) }}>
    {{ $heading ?? $slot }}
    @if($small)
        <small>{{ $small }}</small>
    @endif
</h2>
