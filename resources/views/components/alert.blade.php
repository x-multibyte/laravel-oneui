@props([
    'type' => 'info',
    'icon' => '',
    'dismissible' => false,
])

@php
    $classes = 'alert alert-' . $type;
    $iconClass = match($type) {
        'success' => 'fa-check-circle',
        'info' => 'fa-info-circle',
        'warning' => 'fa-exclamation-circle',
        'danger' => 'fa-times-circle',
        default => 'fa-info-circle',
    };

    if ($icon) {
        $iconClass = $icon;
    }

    if ($dismissible) {
        $classes .= ' alert-dismissible fade show';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} role="alert">
    <div class="d-flex justify-content-between">
        <div class="d-flex align-items-center">
            <i class="fa fa-fw {{ $iconClass }} me-2"></i>
            <div>
                {{ $slot }}
            </div>
        </div>
        @if ($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @endif
    </div>
</div>
