@props([
    'title' => '',
    'options' => '',
    'footer' => '',
])

<div {{ $attributes->merge(['class' => 'block block-rounded']) }}>
    @if ($title)
        <div class="block-header block-header-default">
            <h3 class="block-title">
                {{ $title }}
            </h3>
            @if ($options)
                <div class="block-options">
                    {{ $options }}
                </div>
            @endif
        </div>
    @endif
    <div class="block-content">
        {{ $slot }}
    </div>
    @if ($footer)
        <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
            {{ $footer }}
        </div>
    @endif
</div>
