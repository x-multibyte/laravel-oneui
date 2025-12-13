@props([
    'title' => '',
    'placement' => 'top',
    'trigger' => 'hover focus',
    'animation' => true,
    'html' => false,
    'variant' => 'primary',
    'tagName' => 'button',
    'class' => '',
])

<!-- Tooltip Component -->
<{{ $tagName }} 
    {{ $attributes->merge(['class' => ($tagName == 'button' ? 'btn btn-' . $variant : '') . ' ' . $class]) }}
    type="{{ $tagName == 'button' ? 'button' : '' }}"
    data-bs-toggle="tooltip"
    data-bs-placement="{{ $placement }}"
    data-bs-trigger="{{ $trigger }}"
    data-bs-animation="{{ $animation ? 'true' : 'false' }}"
    data-bs-html="{{ $html ? 'true' : 'false' }}"
    title="{{ $title }}"
>
    {{ $slot }}
</{{ $tagName }}>
