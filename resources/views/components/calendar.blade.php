@props([
    'id' => 'calendar-' . uniqid(),
    'events' => [],
    'editable' => true,
    'droppable' => true,
    'initialView' => 'dayGridMonth',
    'options' => [],
])

@php
    $defaultOptions = [
        'themeSystem' => 'standard',
        'firstDay' => 1,
        'initialView' => $initialView,
        'editable' => $editable,
        'droppable' => $droppable,
        'headerToolbar' => [
            'left' => 'title',
            'right' => 'prev,next today dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        ],
        'events' => $events,
    ];

    $finalOptions = array_merge($defaultOptions, $options);
@endphp

<div id="{{ $id }}" {{ $attributes }}></div>

@once
    @push('js')
        <script src="{{ asset('assets/js/plugins/fullcalendar/index.global.min.js') }}"></script>
    @endpush
@endonce

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let calendarEl = document.getElementById('{{ $id }}');
            if (calendarEl) {
                let calendar = new FullCalendar.Calendar(calendarEl, @json($finalOptions));
                calendar.render();
            }
        });
    </script>
@endpush
