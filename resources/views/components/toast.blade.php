@props([
    'id' => null,
    'title' => null,
    'icon' => null,
    'delay' => 4000,
    'time' => 'just now',
])

@php
    $toastId = $id ?? 'toast-' . uniqid();
@endphp

<div id="{{ $toastId }}" class="toast fade hide" data-delay="{{ $delay }}" role="alert" aria-live="assertive" aria-atomic="true">
    @if($title || $icon)
        <div class="toast-header">
            @if($icon)
                <i class="{{ $icon }} me-2"></i>
            @endif
            
            @if($title)
                <strong class="me-auto">{{ $title }}</strong>
            @endif
            
            @if($time)
                <small class="text-muted">{{ $time }}</small>
            @endif
            
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="toast-body">
        {{ $slot }}
    </div>
</div>
