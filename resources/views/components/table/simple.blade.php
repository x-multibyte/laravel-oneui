@props([
    'striped' => false,
    'bordered' => false,
    'borderless' => false,
    'hover' => false,
    'vcenter' => false,
    'responsive' => false,
])

@php
    $classes = ['table'];
    if ($striped) $classes[] = 'table-striped';
    if ($bordered) $classes[] = 'table-bordered';
    if ($borderless) $classes[] = 'table-borderless';
    if ($hover) $classes[] = 'table-hover';
    if ($vcenter) $classes[] = 'table-vcenter';
    
    $tableClass = implode(' ', $classes);
@endphp

<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            {{ $title ?? 'Table' }}
        </h3>
        <div class="block-options">
             {{ $options ?? '' }}
        </div>
    </div>
    <div class="block-content">
        @if($responsive) <div class="table-responsive"> @endif
        
        <table class="{{ $tableClass }}" {{ $attributes }}>
            {{ $slot }}
        </table>
        
        @if($responsive) </div> @endif
    </div>
</div>
