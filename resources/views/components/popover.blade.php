@props([
    'title' => '',
    'content' => '',
    'placement' => 'top',
    'trigger' => 'click',
    'animation' => true,
    'html' => false,
    'variant' => 'primary',
    'tagName' => 'button',
    'class' => '',
])

<!-- Popover Component -->
<{{ $tagName }} 
    {{ $attributes->merge(['class' => ($tagName == 'button' ? 'btn btn-' . $variant : '') . ' ' . $class]) }}
    type="{{ $tagName == 'button' ? 'button' : '' }}"
    data-bs-toggle="popover"
    data-bs-placement="{{ $placement }}"
    data-bs-trigger="{{ $trigger }}"
    data-bs-animation="{{ $animation ? 'true' : 'false' }}"
    data-bs-html="{{ $html ? 'true' : 'false' }}"
    title="{{ $title }}"
    data-bs-content="{{ $content }}"
>
    {{ $slot }}
</{{ $tagName }}>
