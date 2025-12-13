@props([
    'name',
    'label' => '',
    'options' => [], // ['value' => 'Label'] or simple ['Value']
    'selected' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'help' => '',
])

<div class="mb-4">
    @if ($label)
        <label class="form-label" for="{{ $name }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    
    <select class="form-select @error($name) is-invalid @enderror" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            @if($multiple) multiple @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            {{ $attributes }}>
            
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        
        @foreach ($options as $key => $optionLabel)
            @php
                $optValue = is_numeric($key) ? $optionLabel : $key;
                $isSelected = (string)old($name, $selected) === (string)$optValue;
            @endphp
            <option value="{{ $optValue }}" @if($isSelected) selected @endif>{{ $optionLabel }}</option>
        @endforeach
        
        {{ $slot }}
    </select>
    
    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
