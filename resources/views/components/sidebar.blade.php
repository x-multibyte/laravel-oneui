@props([
    'sidebar_items',
])

<ul class="nav-main">
	@foreach($sidebar_items as $sidebar_item)
		<x-oneui::sidebar-item
				:title="$sidebar_item['title']"
				:url="$sidebar_item['url'] ?? '#'"
				:icon="$sidebar_item['icon'] ?? null"
				:type="$sidebar_item['type'] ?? 'sidebar-item'"
				:open="$sidebar_item['open'] ?? false"
				:items="$sidebar_item['items'] ?? []"/>
	@endforeach
</ul>
