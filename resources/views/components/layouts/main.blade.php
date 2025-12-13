@props([
    'id' => 'main-container',
])

<main id="{{ $id }}" {{ $attributes }}>
    {{ $slot }}
</main>
