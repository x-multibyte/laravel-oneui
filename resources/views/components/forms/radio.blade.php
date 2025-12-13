@props([
    'name',
    'options' => [], // ['value' => 'Label']
    'checked' => null, // Value to check
    'label' => '', // Main label for the group
    'inline' => false,
    'required' => false,
    'disabled' => false,
])

<div class="mb-4">
    @if($label)
        <label class="form-label d-block">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif

    <div class="space-y-2 @if($inline) space-x-2 space-y-0 text-center @endif">
        @foreach($options as $val => $text)
            <div class="form-check @if($inline) form-check-inline @endif">
                <input class="form-check-input @error($name) is-invalid @enderror" 
                       type="radio" 
                       id="{{ $name }}_{{ $val }}" 
                       name="{{ $name }}" 
                       value="{{ $val }}" 
                       @if((string)old($name, $checked) === (string)$val) checked @endif
                       @if($disabled) disabled @endif
                       {{ $attributes }}>
                <label class="form-check-label" for="{{ $name }}_{{ $val }}">{{ $text }}</label>
            </div>
        @endforeach
    </div>
    
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
