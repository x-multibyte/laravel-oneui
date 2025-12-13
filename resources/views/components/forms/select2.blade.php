@props([
    'name',
    'label' => '',
    'options' => [],
    'selected' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'width' => '100%',
])

@php
    $id = $id ?? 'select2-' . uniqid();
@endphp

<div class="mb-4">
    @if ($label)
        <label class="form-label" for="{{ $id }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    
    <select class="js-select2 form-select @error($name) is-invalid @enderror" 
            id="{{ $id }}" 
            name="{{ $name . ($multiple ? '[]' : '') }}" 
            style="width: {{ $width }};" 
            @if($placeholder) data-placeholder="{{ $placeholder }}" @endif
            @if($multiple) multiple @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            {{ $attributes }}>
            
        @if ($placeholder)
            <option></option><!-- Required for data-placeholder -->
        @endif
        
        @foreach ($options as $key => $optionLabel)
            @php
                $optValue = is_numeric($key) ? $optionLabel : $key;
                
                // Handle matching for arrays (multiple select) or single values
                if ($selected instanceof \Illuminate\Support\Collection) {
                    $selected = $selected->toArray();
                }
                
                $isSelected = false;
                $oldValue = old($name, $selected);

                if (is_array($oldValue)) {
                    $isSelected = in_array((string)$optValue, array_map('strval', $oldValue));
                } else {
                    $isSelected = (string)$oldValue === (string)$optValue;
                }
            @endphp
            <option value="{{ $optValue }}" @if($isSelected) selected @endif>{{ $optionLabel }}</option>
        @endforeach
        
        {{ $slot }}
    </select>
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/css/select2.min.css') }}">
    @endpush
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/select2/js/select2.full.min.js') }}"></script>
        <script>One.helpersOnLoad(['jq-select2']);</script>
    @endpush
@endonce
