@props([
    'title',
    'value',
    'icon' => '',
    'href' => 'javascript:void(0)',
    'variant' => 'primary', // Text color for icon or theme
])

<a class="block block-rounded block-link-pop" href="{{ $href }}">
    <div class="block-content block-content-full">
        <div class="fs-sm fw-semibold text-uppercase text-muted">{{ $title }}</div>
        <div class="fs-2 fw-normal text-dark">{{ $value }}</div>
        @if($icon)
            <div class="mt-2 text-{{ $variant }}">
                <i class="{{ $icon }} fa-2x"></i>
            </div>
        @endif
    </div>
</a>
