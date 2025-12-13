@props([
    'dots' => false,
    'arrows' => false,
    'slidesToShow' => 1,
    'centerMode' => false,
    'autoplay' => false,
    'autoplaySpeed' => 3000,
    'infinite' => true,
])

<div {{ $attributes->merge(['class' => 'js-slider']) }}
    data-dots="{{ $dots ? 'true' : 'false' }}"
    data-arrows="{{ $arrows ? 'true' : 'false' }}"
    data-slides-to-show="{{ $slidesToShow }}"
    data-center-mode="{{ $centerMode ? 'true' : 'false' }}"
    data-autoplay="{{ $autoplay ? 'true' : 'false' }}"
    data-autoplay-speed="{{ $autoplaySpeed }}"
    data-infinite="{{ $infinite ? 'true' : 'false' }}">
    {{ $slot }}
</div>

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/slick-carousel/slick.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/slick-carousel/slick-theme.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('assets/js/lib/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/slick-carousel/slick.min.js') }}"></script>
    @endpush
@endonce

@push('js')
    <script>One.helpersOnLoad(['jq-slick']);</script>
@endpush
