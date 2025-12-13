@props([
    'icon' => 'fa fa-circle',
    'iconColor' => 'bg-body-light', // e.g., bg-success, bg-info
    'title' => '',
    'time' => '',
    'position' => '', // 'left', 'right', or empty for default
])

@php
    $class = 'timeline-event';
    if ($position === 'right') {
        $class .= ' timeline-event-alt';
    }
@endphp

<li {{ $attributes->merge(['class' => $class]) }}>
    <div class="timeline-event-icon {{ $iconColor }}">
        <i class="{{ $icon }}"></i>
    </div>
    <div class="timeline-event-block block">
        @if($title || $time)
            <div class="block-header block-header-default">
                @if($title)
                    <h3 class="block-title">{{ $title }}</h3>
                @endif
                @if($time)
                    <div class="block-options">
                        <div class="timeline-event-time block-options-item fs-sm fw-semibold">
                            {{ $time }}
                        </div>
                    </div>
                @endif
            </div>
        @endif
        <div class="block-content">
            {{ $slot }}
        </div>
    </div>
</li>
