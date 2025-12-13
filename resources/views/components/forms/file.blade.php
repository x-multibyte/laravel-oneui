@props([
    'name',
    'id' => null,
    'multiple' => false,
    'accept' => null,
])

@php
    $id = $id ?? 'file-' . uniqid();
@endphp

<input 
    type="file"
    id="{{ $id }}"
    name="{{ $name }}"
    {{ $attributes->merge(['class' => 'form-control']) }}
    @if($multiple) multiple @endif
    @if($accept) accept="{{ $accept }}" @endif
/>
