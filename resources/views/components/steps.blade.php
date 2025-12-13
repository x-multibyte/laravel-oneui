@props([
    'steps' => [], // Array of ['title' => 'Step 1', 'subtitle' => 'Registration', 'completed' => true, 'active' => false]
    'progress' => null, // Optional progress percentage (0-100)
    'variant' => 'simple', // simple, alternate
])

@php
    $navClasses = 'd-flex flex-column gap-2';
    if ($variant === 'simple') {
        $navClasses .= ' flex-md-row';
    } else {
        $navClasses .= ' flex-lg-row';
    }
@endphp

<div {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @if($progress !== null)
        <div class="progress mb-2" style="height: 10px;" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar" style="width: {{ $progress }}%;"></div>
        </div>
    @endif
    
    <nav class="{{ $navClasses }} items-center justify-content-between">
        @foreach($steps as $index => $step)
            @if($variant === 'simple')
                {{-- Simple Variant --}}
                <a href="javascript:void(0)" 
                   class="btn btn-lg btn-alt-secondary bg-transparent w-100 text-start fs-sm d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="{{ $step['active'] ?? false ? 'text-primary' : '' }}">
                            Step {{ $index + 1 }}
                        </div>
                        <div class="fw-normal">{{ $step['title'] }}</div>
                    </div>
                    <div class="{{ ($step['completed'] ?? false) ? 'text-primary' : 'opacity-25' }}">
                        <i class="fa fa-fw fa-check"></i>
                    </div>
                </a>
            @else
                {{-- Alternate Variant --}}
                <a href="javascript:void(0)" 
                   class="btn btn-lg btn-alt-secondary bg-transparent w-100 text-start fs-sm d-flex align-items-center justify-content-between gap-3">
                    @if($step['completed'] ?? false)
                        <div class="flex-grow-0 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="fa fa-fw fa-check"></i>
                        </div>
                    @elseif($step['active'] ?? false)
                        <div class="flex-grow-0 rounded-circle border border-3 border-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            {{ $index + 1 }}
                        </div>
                    @else
                        <div class="flex-grow-0 rounded-circle bg-body-dark d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            {{ $index + 1 }}
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="{{ $step['active'] ?? false ? 'text-primary' : '' }}">{{ $step['title'] }}</div>
                        @if(isset($step['subtitle']))
                            <div class="fw-normal">{{ $step['subtitle'] }}</div>
                        @endif
                    </div>
                </a>
            @endif
        @endforeach
    </nav>
    
    {{-- Content Slot --}}
    @if($slot->isNotEmpty())
        <div class="rounded-2 py-4 bg-body-light">
            {{ $slot }}
        </div>
    @endif
</div>
