@props([
    'variant' => 'primary',
    'icon' => null,
    'title' => null,
    'value' => null,
])

<a {{ $attributes->merge(['class' => 'block block-rounded block-link-shadow text-center']) }}>
    <div class="block-content block-content-full">
        @if($icon)
            <div class="item item-2x item-circle bg-{{ $variant }}-light mx-auto">
                <i class="{{ $icon }} text-{{ $variant }}"></i>
            </div>
        @endif
    </div>
    
    <div class="block-content py-2 bg-body-light">
        @if($title)
            <p class="fw-medium fs-sm text-muted mb-0">{{ $title }}</p>
        @endif
        
        @if($value)
            <p class="fs-3 fw-bold mb-0">{{ $value }}</p>
        @endif
        
        {{ $slot }}
    </div>
</a>
