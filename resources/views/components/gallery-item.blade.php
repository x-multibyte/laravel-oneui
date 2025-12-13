@props([
    'src', // The large image source (href)
    'thumbnail' => null, // The thumbnail source (src)
    'title' => '',
    'group' => 'gallery', // Optional grouping if using multiple galleries, though OneUI helper groups by container
    'fit' => false, // fluid width
])

<a {{ $attributes->merge(['class' => 'img-link img-link-zoom-in img-thumb img-lightbox']) }} href="{{ $src }}">
    @if($thumbnail)
        <img class="img-fluid" src="{{ $thumbnail }}" alt="{{ $title }}">
    @else
        {{ $slot }}
    @endif
</a>
