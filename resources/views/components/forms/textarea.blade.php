@props([
    'name',
    'label' => '',
    'value' => '',
    'placeholder' => '',
    'rows' => 4,
    'required' => false,
    'disabled' => false,
    'help' => '',
])

<div class="mb-4">
    @if ($label)
        <label class="form-label" for="{{ $name }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    
    <textarea class="form-control @error($name) is-invalid @enderror" 
              id="{{ $name }}" 
              name="{{ $name }}" 
              rows="{{ $rows }}" 
              placeholder="{{ $placeholder }}"
              @if($required) required @endif
              @if($disabled) disabled @endif
              {{ $attributes }}>{{ old($name, $value) }}</textarea>
    
    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
