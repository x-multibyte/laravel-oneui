@props([
    'icon' => null,
    'title' => null,
    'value' => null,
    'variant' => 'primary', // primary, success, warning, danger, info
    'trend' => null, // up, down
    'trendValue' => null,
])

<div {{ $attributes->merge(['class' => 'block block-rounded']) }}>
    <div class="block-content block-content-full">
        <div class="d-flex align-items-center">
            @if($icon)
                <div class="flex-shrink-0 me-3">
                    <div class="item item-rounded item-2x bg-{{ $variant }}-light">
                        <i class="{{ $icon }} text-{{ $variant }}"></i>
                    </div>
                </div>
            @endif
            
            <div class="flex-grow-1">
                @if($title)
                    <div class="fs-sm fw-semibold text-muted text-uppercase">{{ $title }}</div>
                @endif
                
                @if($value)
                    <div class="fs-2 fw-bold">{{ $value }}</div>
                @endif
                
                @if($trend && $trendValue)
                    <div class="fs-sm">
                        <i class="fa fa-caret-{{ $trend }} text-{{ $trend === 'up' ? 'success' : 'danger' }}"></i>
                        <span class="fw-semibold">{{ $trendValue }}</span>
                    </div>
                @endif
                
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
