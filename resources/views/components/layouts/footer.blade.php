@props([
    'id' => 'page-footer',
    'bg' => 'bg-body-light',
])

<footer id="{{ $id }}" class="{{ $bg }}">
    <div class="content py-3">
        {{ $slot }}
    </div>
</footer>
