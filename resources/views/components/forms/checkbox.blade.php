@props([
    'name',
    'label' => '',
    'value' => 1,
    'checked' => false,
    'disabled' => false,
    'inline' => false,
    'switch' => false,
])

@php
    $containerClass = 'form-check';
    if ($inline) $containerClass .= ' form-check-inline';
    if ($switch) $containerClass .= ' form-switch';
@endphp

<div class="{{ $containerClass }} mb-3">
    <input class="form-check-input @error($name) is-invalid @enderror" 
           type="checkbox" 
           id="{{ $name }}_{{ $value }}" 
           name="{{ $name }}" 
           value="{{ $value }}"
           @if(old($name, $checked)) checked @endif
           @if($disabled) disabled @endif
           {{ $attributes }}>
           
    @if ($label)
        <label class="form-check-label" for="{{ $name }}_{{ $value }}">
            {{ $label }}
        </label>
    @endif
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
