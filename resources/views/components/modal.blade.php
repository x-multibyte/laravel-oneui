@props([
    'id',
    'title' => '',
    'size' => 'md', // sm, md, lg, xl, fullscreen
    'centered' => false,
    'scrollable' => false,
    'static' => false,
    'animation' => 'fade', // fade, popin, popout, slideup, slideright, slideleft, fromright, fromleft, none
    'footer' => null,
    'options' => null,
    'bodyClass' => '',
])

@php
	$modalClasses = ['modal'];
	if ($animation !== 'none') {
		$modalClasses[] = 'fade';
	}

	$dialogClasses = ['modal-dialog'];
	if ($size !== 'md') {
		$dialogClasses[] = 'modal-' . $size;
	}
	if ($centered) {
		$dialogClasses[] = 'modal-dialog-centered';
	}
	if ($scrollable) {
		$dialogClasses[] = 'modal-dialog-scrollable';
	}

	// OneUI specific animation classes for modal-dialog
	$animations = [
		'popin' => 'modal-dialog-popin',
		'popout' => 'modal-dialog-popout',
		'slideup' => 'modal-dialog-slideup',
		'slideright' => 'modal-dialog-slideright',
		'slideleft' => 'modal-dialog-slideleft',
		'fromright' => 'modal-dialog-fromright',
		'fromleft' => 'modal-dialog-fromleft',
	];

	if (array_key_exists($animation, $animations)) {
		$dialogClasses[] = $animations[$animation];
	}
@endphp

<div class="{{ implode(' ', $modalClasses) }}"
     id="{{ $id }}"
     tabindex="-1"
     role="dialog"
     aria-labelledby="{{ $id }}"
     aria-hidden="true"
     @if($static) data-bs-backdrop="static" @endif
		{{ $attributes }}
>
	<div class="{{ implode(' ', $dialogClasses) }}" role="document">
		<div class="modal-content">
			<div class="block block-rounded block-transparent mb-0">
				<div class="block-header block-header-default">
					<h3 class="block-title">{{ $title }}</h3>
					<div class="block-options">
						{{ $options }}
						<button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
							<i class="fa fa-fw fa-times"></i>
						</button>
					</div>
				</div>
				<div class="block-content fs-sm {{ $bodyClass }}">
					{{ $slot }}
				</div>
				@if($footer)
					<div class="block-content block-content-full text-end bg-body">
						{{ $footer }}
					</div>
				@endif
			</div>
		</div>
	</div>
</div>
