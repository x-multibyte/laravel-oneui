@props([
    'variant' => 'default', // default, spinner, dots, bars
])

@php
    $spinnerClass = match($variant) {
        'spinner' => 'spinner-border',
        'grow' => 'spinner-grow',
        'dots' => 'spinner-border spinner-border-sm',
        'bars' => 'spinner-border',
        default => 'spinner-border'
    };
@endphp

<div {{ $attributes->merge(['class' => $spinnerClass]) }} role="status">
    @if($slot->isEmpty())
        <span class="visually-hidden">Loading...</span>
    @else
        {{ $slot }}
    @endif
</div>
