@props([
    'size' => 'md',  // xs, sm, md, lg, xl
    'rounded' => false,
    'thumbnail' => false,
    'fluid' => false,
])

@php
    $classes = [];
    
    if ($fluid) {
        $classes[] = 'img-fluid';
    }
    
    if ($thumbnail) {
        $classes[] = 'img-thumbnail';
    }
    
    if ($rounded) {
        $classes[] = 'rounded';
    }
    
    // Avatar sizes
    if (str_contains($attributes->get('class', ''), 'img-avatar')) {
        if ($size !== 'md') {
            $classes[] = 'img-avatar' . ($size === 'xs' ? '16' : ($size === 'sm' ? '32' : ($size === 'lg' ? '96' : ($size === 'xl' ? '128' : '48'))));
        } else {
            $classes[] = 'img-avatar48';
        }
    }
    
    $classString = implode(' ', $classes);
@endphp

<img {{ $attributes->merge(['class' => $classString]) }} />
