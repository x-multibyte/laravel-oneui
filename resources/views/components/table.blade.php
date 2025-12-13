@props([
    'headers' => [],
    'striped' => false,
    'hover' => false,
    'borderless' => false,
    'vcenter' => true,
])

@php
    $tableClass = 'table';
    if ($striped) $tableClass .= ' table-striped';
    if ($hover) $tableClass .= ' table-hover';
    if ($borderless) $tableClass .= ' table-borderless';
    if ($vcenter) $tableClass .= ' table-vcenter';
@endphp

<div class="table-responsive">
    <table {{ $attributes->merge(['class' => $tableClass]) }}>
        @if (!empty($headers))
            <thead>
                <tr>
                    @foreach ($headers as $header)
                        <th class="{{ $loop->first ? 'ps-0' : '' }} {{ $loop->last ? 'pe-0 text-end' : '' }}">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
