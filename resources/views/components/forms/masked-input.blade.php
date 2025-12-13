@props([
    'name',
    'mask', // e.g. '99/99/9999' or '(999) 999-9999'
    'value' => '',
    'label' => '',
    'placeholder' => '',
    'id' => null,
    'required' => false,
    'disabled' => false,
])

@php
    $id = $id ?? 'masked-' . uniqid();
@endphp

<div class="mb-4">
    @if($label)
        <label class="form-label" for="{{ $id }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    <input type="text" 
           class="form-control js-masked-input @error($name) is-invalid @enderror" 
           id="{{ $id }}" 
           name="{{ $name }}" 
           placeholder="{{ $placeholder }}" 
           value="{{ old($name, $value) }}"
           data-mask="{{ $mask }}"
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
        <script src="{{ asset('assets/js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Initialize generic masked inputs
                jQuery('.js-masked-input').each(function(){
                    var el = jQuery(this);
                    var mask = el.data('mask');
                    if(mask) {
                        el.mask(mask);
                    }
                });
            });
        </script>
    @endpush
@endonce
