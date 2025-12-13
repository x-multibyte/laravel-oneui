@props([
    'id' => 'page-header',
    'fixed' => false,
    'dark' => false,
])

@php
    $classes = [];
    
    if ($fixed) {
        // Fixed header will be handled by page-container
    }
@endphp

<header id="{{ $id }}" {{ $attributes->merge(['class' => '']) }}>
    {{-- Header Content --}}
    <div class="content-header">
        {{-- Left Section --}}
        @isset($left)
            <div class="d-flex align-items-center">
                {{ $left }}
            </div>
        @endisset
        
        {{-- Right Section --}}
        @isset($right)
            <div class="d-flex align-items-center">
                {{ $right }}
            </div>
        @endisset
        
        {{-- Default slot if no left/right sections defined --}}
        @if(!isset($left) && !isset($right))
            {{ $slot }}
        @endif
    </div>
    
    {{-- Header Search (Optional) --}}
    @isset($search)
        <div id="page-header-search" class="overlay-header bg-body-extra-light">
            <div class="content-header">
                {{ $search }}
            </div>
        </div>
    @endisset
    
    {{-- Header Loader (Optional) --}}
    @isset($loader)
        <div id="page-header-loader" class="overlay-header bg-body-extra-light">
            <div class="content-header">
                {{ $loader }}
            </div>
        </div>
    @endisset
</header>
