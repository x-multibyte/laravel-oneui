@props([
    'id' => 'chart-' . uniqid(),
    'type' => 'line',
    'data' => [],
    'options' => [],
    'height' => '300px'
])

<div style="height: {{ $height }}; position: relative; width: 100%;">
    <canvas id="{{ $id }}"></canvas>
</div>

@once
    @push('js_after')
        <!-- Ensure Chart.js is loaded -->
        <script src="{{ asset('assets/js/plugins/chart.js/chart.umd.js') }}"></script>
    @endpush
@endonce

@push('js_after')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('{{ $id }}');
        
        // Merge default options with OneUI styling preferences if needed
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            tension: 0.4,
        };

        const userOptions = @json($options);
        const finalOptions = { ...defaultOptions, ...userOptions };

        if (typeof Chart !== 'undefined') {
            new Chart(ctx, {
                type: '{{ $type }}',
                data: @json($data),
                options: finalOptions
            });
        }
    });
</script>
@endpush
