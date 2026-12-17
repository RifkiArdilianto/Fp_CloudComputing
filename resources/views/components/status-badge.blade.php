@props([
    'color' => 'gray', // green, yellow, red, gray, blue
])

@php
    $map = [
        'green' => 'cc-badge-green',
        'yellow' => 'cc-badge-yellow',
        'red' => 'cc-badge-red',
        'blue' => 'cc-badge-blue',
        'gray' => 'cc-badge-gray',
    ];
    $cls = $map[$color] ?? 'cc-badge-gray';
@endphp

<span {{ $attributes->merge(['class' => 'cc-badge ' . $cls]) }}>
    {{ $slot }}
</span>
