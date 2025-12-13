@props([
    'type' => 'content_toggle', // content_toggle, fullscreen_toggle, refresh_toggle, state_toggle, close, pin
    'icon' => null,
])

@php
    $action = $type;
    $defaultIcon = 'si si-arrow-up'; // default for toggle? No, usually generic or arrow

    switch ($type) {
        case 'content_toggle':
            $defaultIcon = 'si si-arrow-up'; // Arrow rotates automatically in OneUI
            break;
        case 'fullscreen_toggle':
            $defaultIcon = 'si si-size-fullscreen';
            break;
        case 'refresh_toggle': // Demo refresh (loading state)
        case 'state_toggle':
            $action = 'state_toggle';
            $defaultIcon = 'si si-refresh';
            break;
        case 'close':
            $defaultIcon = 'si si-close';
            break;
        case 'pin':
            $defaultIcon = 'si si-pin';
            break;
        default:
            $defaultIcon = 'si si-settings';
    }

    $finalIcon = $icon ?? $defaultIcon;
@endphp

<button type="button" {{ $attributes->merge(['class' => 'btn-block-option']) }} data-toggle="block-option" data-action="{{ $action }}" @if($action === 'state_toggle') data-action-mode="demo" @endif>
    <i class="{{ $finalIcon }}"></i>
</button>
