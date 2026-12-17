@props([
    'label',
    'value',
    'hint' => null,
    'badge' => null,
    'badgeColor' => 'green',
])

<div {{ $attributes->merge(['class' => 'cc-card']) }}>
    <div class="flex-between">
        <span class="text-sm text-muted" style="font-weight: 600;">{{ $label }}</span>
        @if($badge)
            <x-status-badge :color="$badgeColor">{{ $badge }}</x-status-badge>
        @endif
    </div>
    <div style="font-size: 1.65rem; font-weight: 800; margin-top: 6px; letter-spacing: -0.02em;">
        {{ $value }}
    </div>
    @if($hint)
        <div class="text-xs text-muted mt-1">{{ $hint }}</div>
    @endif
    {{ $slot }}
</div>
