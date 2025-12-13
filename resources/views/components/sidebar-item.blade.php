@props([
    'title',
    'url' => '#',
    'icon' => config('oneui.sidebar.icon'),
    'type' => 'sidebar-item',
    'open' => false,
    'items' => [],
])

<li @class([
        'nav-main-item' => $type === 'sidebar-item',
        'nav-main-heading' => $type === 'sidebar-heading',
        'open' => $open,
        ])>
	@if(isset($type) && $type === 'sidebar-item')
		<a href="{{ $url }}" @class(['nav-main-link', 'nav-main-link-submenu' => count($items) > 0]) data-toggle="submenu" aria-haspopup="true" aria-expanded="true">
			@if($icon)
				<i class="nav-main-link-icon {{ $icon }}"></i>
			@endif
			<span class="nav-main-link-name">{{ $title }}</span>
		</a>
	@else
		{{ $title }}
	@endif
	@if(count($items) > 0)
		<ul class="nav-main-submenu">
			@foreach($items as $item)
				<x-oneui::sidebar-item :title="$item['title']" :url="$item['url']" :icon="$item['icon']" :type="$item['type']" :items="$item['items']"/>
			@endforeach
		</ul>
	@endif
</li>
