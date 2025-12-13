<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($title || isset($header))
        <div class="{{ $headerClass }}">
            @isset($header)
                {{ $header }}
            @else
                <h3 class="block-title">{{ $title }}</h3>
                @isset($options)
                    <div class="block-options">
                        {{ $options }}
                    </div>
                @endisset
            @endisset
        </div>
    @endif
    
    <div class="{{ $contentClass }}{{ isset($contentClass) ? ' ' . $contentClass : '' }}">
        {{ $slot }}
    </div>
    
    @isset($footer)
        <div class="block-footer">
            {{ $footer }}
        </div>
    @endisset
</div>

