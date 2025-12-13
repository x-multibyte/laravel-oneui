@props([
    'variant' => 'primary',
])

<div {{ $attributes->merge(['class' => 'item item-rounded bg-' . $variant]) }}>
    {{ $slot }}
</div>
