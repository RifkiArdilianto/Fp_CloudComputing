@props(['setting'])

@php
    $live = ($setting?->driver ?: config('services.panel.driver')) === 'api';
    [$state, $label] = $live ? match ($setting?->last_ping_status) {
        'online' => ['live', 'LIVE'],
        'unreachable' => ['offline', 'TERPUTUS'],
        default => ['pending', 'BELUM DIUJI'],
    } : ['mock', 'MOCK MODE'];
@endphp

<span class="server-mode server-mode-{{ $state }}" role="status" aria-label="Status server">
    @if($state === 'live')
        <svg width="15" height="14" viewBox="0 0 18 16" fill="none" aria-hidden="true">
            <circle cx="9" cy="8" r="2" fill="currentColor"/>
            <path d="M5.8 4.8a4.5 4.5 0 0 0 0 6.4m6.4-6.4a4.5 4.5 0 0 1 0 6.4M3.7 2.7a7.5 7.5 0 0 0 0 10.6M14.3 2.7a7.5 7.5 0 0 1 0 10.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
    @endif
    {{ $label }}
</span>
