@props([
    'variant' => null,  // primary, success, info, warning, danger
    'value' => 0,
    'max' => 100,
    'min' => 0,
    'striped' => false,
    'animated' => false,
    'label' => null,
    'height' => null,  // sm, lg
])

@php
    $classes = 'progress-bar';
    
    if ($variant) {
        $classes .= ' bg-' . $variant;
    }
    
    if ($striped) {
        $classes .= ' progress-bar-striped';
    }
    
    if ($animated) {
        $classes .= ' progress-bar-animated';
    }
    
    $percentage = ($value / $max) * 100;
    
    $progressClasses = 'progress';
    if ($height) {
        $progressClasses .= ' progress-' . $height;
    }
@endphp

<div {{ $attributes->merge(['class' => $progressClasses]) }}>
    <div class="{{ $classes }}" role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="{{ $min }}" aria-valuemax="{{ $max }}" style="width: {{ $percentage }}%">
        {{ $label ?? ($slot->isEmpty() ? '' : $slot) }}
    </div>
</div>
