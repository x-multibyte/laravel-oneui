@props([
    'type' => 'default',  // default, inline, cover
    'cols' => 3,  // Number of columns (2, 3, 4, 5, 6)
    'gutter' => 3,  // Gutter size (0-5)
])

@php
    $containerClass = $type === 'inline' ? 'd-inline-flex flex-wrap' : 'row g-' . $gutter;
    $itemClass = $type === 'inline' ? '' : 'col-md-' . (12 / $cols);
@endphp

<div {{ $attributes->merge(['class' => $containerClass]) }}>
    {{ $slot }}
</div>
