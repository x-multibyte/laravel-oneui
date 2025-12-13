@props([
    'url' => '#',
    'text' => 'OneUI',
    'text_mini' => '<i class="fa fa-circle-notch text-primary"></i>',
])
<a class="fw-semibold text-dual" href="{{ $url }}">
	<span class="smini-visible">{!! $text_mini !!}</span>
	<span class="smini-hide fs-5 tracking-wider">{{ $text }}</span>
</a>
