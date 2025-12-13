@props([
    'name',
    'label' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'prepend' => '', // Can be text or HTML (e.g. icon)
    'append' => '',
    'prependText' => '', // Simple text
    'appendText' => '',
])

<div class="mb-4">
    @if ($label)
        <label class="form-label" for="{{ $name }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    
    <div class="input-group">
        @if($prepend || $prependText)
            <span class="input-group-text">
                @if($prepend) {!! $prepend !!} @else {{ $prependText }} @endif
            </span>
        @endif
        
        <input type="{{ $type }}" 
               class="form-control @error($name) is-invalid @enderror" 
               id="{{ $name }}" 
               name="{{ $name }}" 
               value="{{ old($name, $value) }}" 
               placeholder="{{ $placeholder }}"
               @if($required) required @endif
               @if($disabled) disabled @endif
               {{ $attributes }}
        >
        
        @if($append || $appendText)
            <span class="input-group-text">
                @if($append) {!! $append !!} @else {{ $appendText }} @endif
            </span>
        @endif
    </div>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
