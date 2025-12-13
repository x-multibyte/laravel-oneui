@props([
    'variant' => 'primary',
    'size' => null,
    'outline' => false,
    'squared' => false,
    'type' => 'button',
    'href' => null,
    'disabled' => false, // Added disabled prop
])

@php
    $classes = 'btn';

    if ($outline) {
        $classes .= ' btn-outline-' . $variant;
    } elseif (str_starts_with($variant, 'alt-')) {
        $classes .= ' btn-' . $variant;
    } else {
        $classes .= ' btn-' . $variant;
    }

    if ($size) {
        $classes .= ' btn-' . $size;
    }

    if ($squared) {
        $classes .= ' rounded-0';
    }

    $tag = $href ? 'a' : 'button';
    // The attributes merging logic is simplified as href, type, and disabled are now handled directly in the HTML
    // We only need to ensure the base $attributes are passed through, and class is merged.
    // The new HTML structure explicitly handles href, type, and disabled.
    // So, we just need to ensure $attributes is an AttributeBag and merge the class.
    // The original $attributes variable was used to merge href/type and class.
    // Now, the HTML directly sets href/type/disabled, and merges class.
    // So, the $attributes variable here should just be the base $attributes passed to the component.
    // The class merging is done directly in the HTML now: $attributes->merge(['class' => $classes])
    // So, this line can be removed or simplified if it's not needed for other attributes.
    // For consistency and to ensure $attributes is an AttributeBag, we can keep it as is,
    // but the href/type merging part is redundant with the new HTML.
    // Let's simplify it to just pass through $attributes, as the class merging is done in the HTML.
    // If there are other attributes passed to the component, they will be included via $attributes->merge(['class' => $classes]) in the HTML.
    // So, the $attributes variable in PHP block is no longer needed to explicitly set href/type/class.
    // We can remove the assignment to $attributes here, as it's directly used in the HTML.
    // $attributes = $attributes->merge([]); // This would ensure it's an AttributeBag if it wasn't already.
    // However, $attributes is already an AttributeBag from @props, so no explicit merge is needed here for it.
@endphp

<{{ $tag }}
    {{ $attributes->merge(['class' => $classes]) }}
    @if($tag === 'a' && $href) href="{{ $href }}" @endif
    @if($tag === 'button') type="{{ $type }}" @endif
    @if($disabled) {{ $tag === 'a' ? 'aria-disabled=true' : 'disabled' }} @endif
>
    {{ $slot }}
</{{ $tag }}>
