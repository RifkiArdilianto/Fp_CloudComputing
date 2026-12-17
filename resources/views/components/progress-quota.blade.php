@props([
    'label' => null,
    'used' => 0,
    'total' => 100,
    'unit' => '',
])

@php
    $percent = $total > 0 ? min(100, round(($used / $total) * 100)) : 0;
    $barClass = $percent >= 85 ? 'danger' : ($percent >= 70 ? 'warn' : '');
@endphp

<div {{ $attributes }}>
    @if($label)
        <div class="flex-between text-xs mb-2" style="margin-bottom: 4px;">
            <span style="font-weight: 700;">{{ $label }}</span>
            <span class="text-muted">{{ $used }} / {{ $total }}{{ $unit ? ' ' . $unit : '' }}</span>
        </div>
    @endif
    <div class="progress-track">
        <div class="progress-fill {{ $barClass }}" style="width: {{ $percent }}%;"></div>
    </div>
</div>
