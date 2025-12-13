@props([
    'title' => null,
    'subtitle' => null,
    'bg' => 'bg-body-light',  // bg-body-light, bg-primary, bg-success, etc.
    'full' => true,  // full width content
])

@php
    $contentClass = 'content';
    if ($full) {
        $contentClass .= ' content-full';
    }
@endphp

<div class="{{ $bg }}">
    <div class="{{ $contentClass }}">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2">
            {{-- Title Section --}}
            <div class="flex-grow-1">
                @if($title || isset($titleSlot))
                    @isset($titleSlot)
                        {{ $titleSlot }}
                    @else
                        <h1 class="h3 fw-bold mb-{{ $subtitle ? '1' : '0' }}">
                            {{ $title }}
                        </h1>
                        @if($subtitle)
                            <h2 class="fs-base lh-base fw-medium text-muted mb-0">
                                {{ $subtitle }}
                            </h2>
                        @endif
                    @endisset
                @endif
                
                {{-- Default slot for custom title content --}}
                @if(!$title && !isset($titleSlot) && !isset($breadcrumb))
                    {{ $slot }}
                @endif
            </div>
            
            {{-- Breadcrumb Section --}}
            @isset($breadcrumb)
                <nav class="flex-shrink-0 mt-3 mt-sm-0 ms-sm-3" aria-label="breadcrumb">
                    {{ $breadcrumb }}
                </nav>
            @endisset
        </div>
    </div>
</div>
