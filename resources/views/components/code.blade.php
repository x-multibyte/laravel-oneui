@props([
    'language' => 'php',
])

<pre><code class="language-{{ $language }}">{{ $slot }}</code></pre>

@once
@push('scripts')
<script src="{{ asset('vendor/oneui/js/plugins/highlight.js/highlight.min.js') }}"></script>
<script>
One.helpers('js-highlightjs');
</script>
@endpush
@endonce
