@props([
    'active' => false,
    'caption' => null,
])

<div {{ $attributes->merge(['class' => 'carousel-item' . ($active ? ' active' : '')]) }}>
    {{ $slot }}
    
    @if($caption)
        <div class="carousel-caption d-none d-md-block bg-black-50 rounded-3 px-3">
            {{ $caption }}
        </div>
    @endif
</div>
