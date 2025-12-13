@props([
    'tabs' => [], // Array of ['id' => 'tab1', 'title' => 'Tab 1', 'icon' => 'fa fa-home']
    'active' => null,
    'navClass' => 'nav-tabs-block', // nav-tabs, nav-tabs-block, nav-tabs-alt, nav-pills
    'contentClass' => 'block-content',
    'justified' => false,
])

@php
    $activeId = $active ?? ($tabs[0]['id'] ?? null);
    $navClasses = 'nav ' . $navClass;
    if ($justified) {
        $navClasses .= ' nav-justified';
    }
@endphp

<div {{ $attributes->merge(['class' => 'block block-rounded']) }}>
    <ul class="{{ $navClasses }}" role="tablist">
        @foreach($tabs as $tab)
            <li class="nav-item">
                <button type="button" 
                        class="nav-link {{ $activeId === $tab['id'] ? 'active' : '' }}" 
                        id="tab-{{ $tab['id'] }}" 
                        data-bs-toggle="tab" 
                        data-bs-target="#pane-{{ $tab['id'] }}" 
                        role="tab" 
                        aria-controls="pane-{{ $tab['id'] }}" 
                        aria-selected="{{ $activeId === $tab['id'] ? 'true' : 'false' }}">
                    @if(isset($tab['icon']))
                        <i class="{{ $tab['icon'] }} me-1"></i>
                    @endif
                    {{ $tab['title'] }}
                </button>
            </li>
        @endforeach
    </ul>
    <div class="tab-content {{ $contentClass }}">
        @foreach($tabs as $tab)
            <div class="tab-pane {{ $activeId === $tab['id'] ? 'active' : '' }}" 
                 id="pane-{{ $tab['id'] }}" 
                 role="tabpanel" 
                 aria-labelledby="tab-{{ $tab['id'] }}" 
                 tabindex="0">
                
                {{-- Render Slot with the name of the Key --}}
                @if(isset(${$tab['id']}))
                    {{ ${$tab['id']} }}
                @else
                    {{-- Fallback or empty --}}
                    {!! $tab['content'] ?? '' !!}
                @endif
            </div>
        @endforeach
    </div>
</div>
