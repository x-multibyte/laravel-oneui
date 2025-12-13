@props([
    'name',
    'label' => '',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'maxlength' => 20,
    'threshold' => 0, // When to show (0 = always)
    'placement' => 'bottom-right', // top|bottom|left|right|top-right|...
    'warningClass' => 'badge bg-warning',
    'limitReachedClass' => 'badge bg-danger',
])

<div class="mb-4">
    @if ($label)
        <label class="form-label" for="{{ $name }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    
    <input type="text" 
           class="js-maxlength form-control @error($name) is-invalid @enderror" 
           id="{{ $name }}" 
           name="{{ $name }}" 
           value="{{ old($name, $value) }}" 
           placeholder="{{ $placeholder }}"
           maxlength="{{ $maxlength }}"
           data-threshold="{{ $threshold }}"
           data-always-show="true" 
           data-placement="{{ $placement }}"
           data-warning-class="{{ $warningClass }}"
           data-limit-reached-class="{{ $limitReachedClass }}"
           @if($required) required @endif
           @if($disabled) disabled @endif
           {{ $attributes }}
    >
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@once
    @push('js_after')
        <script src="{{ asset('assets/js/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
        <script>One.helpersOnLoad(['jq-maxlength']);</script>
    @endpush
@endonce
