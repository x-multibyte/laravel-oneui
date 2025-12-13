@props([
    'id' => 'carousel-' . uniqid(),
    'fade' => false,
    'controls' => true,
    'indicators' => false,
    'interval' => 5000,
    'ride' => 'carousel', // carousel or false
])

@php
    $classes = ['carousel', 'slide'];
    if ($fade) {
        $classes[] = 'carousel-fade';
    }
@endphp

<div 
    id="{{ $id }}" 
    class="{{ implode(' ', $classes) }}"
    @if($interval) data-bs-interval="{{ $interval }}" @endif
    @if($ride) data-bs-ride="{{ $ride }}" @endif
    {{ $attributes }}
>
    @if($indicators)
        {{ $indicators }}
    @endif
    
    <div class="carousel-inner">
        {{ $slot }}
    </div>
    
    @if($controls)
        <button class="carousel-control-prev" type="button" data-bs-target="#{{ $id }}" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#{{ $id }}" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    @endif
</div>
