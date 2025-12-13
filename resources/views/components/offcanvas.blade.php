@props([
    'id' => null,
    'show' => false,
    'placement' => 'end', // start, end, top, bottom
    'backdrop' => true,
    'scroll' => false,
])

@php
    $classes = ['offcanvas', 'offcanvas-' . $placement];
    if ($show) {
        $classes[] = 'show';
    }
    $id = $id ?? 'offcanvas-' . uniqid();
@endphp

<div 
    class="{{ implode(' ', $classes) }}" 
    tabindex="-1" 
    id="{{ $id }}"
    @if($backdrop) data-bs-backdrop="true" @else data-bs-backdrop="false" @endif
    @if($scroll) data-bs-scroll="true" @endif
    {{ $attributes }}
>
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">{{ $title ?? '' }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        {{ $slot }}
    </div>
</div>
