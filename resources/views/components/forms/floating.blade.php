@props([
    'label' => null,
])

<div {{ $attributes->merge(['class' => 'form-floating']) }}>
    {{ $slot }}
    
    @if($label)
        {{ $label }}
    @endif
</div>
