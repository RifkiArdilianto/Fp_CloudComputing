@extends('layouts.app')

@section('title', 'Log Server — cloudcuy Admin')
@section('page_title', 'System & Provisioning Logs')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <a href="{{ route('admin.server.index') }}" class="text-sm text-muted">← Kembali ke Server</a>
        <h1 style="margin: 4px 0 0; font-size: 1.6rem; font-weight: 800;">System &amp; Provisioning Logs</h1>
    </div>
</div>

<div class="cc-card mb-3">
    <div class="flex-between mb-2">
        <strong>System &amp; Provisioning Console Log</strong>
        <x-status-badge color="green">Live Tail</x-status-badge>
    </div>
    <div class="console-box">
        @forelse($consoleLogs as $log)
            @php
                $lvlClass = match($log->level) {
                    'ok' => 'console-ok',
                    'warn' => 'console-warn',
                    'error' => 'console-error',
                    default => 'console-info',
                };
            @endphp
            <div>
                <span style="color: #94A3B8;">[{{ $log->created_at?->format('H:i:s') }}]</span>
                <span class="{{ $lvlClass }}">[{{ strtoupper($log->level) }}]</span>
                <span style="color: #CBD5E1;">({{ $log->service }})</span>
                {{ $log->message }}
            </div>
        @empty
            <div style="color: #94A3B8;">Belum ada aktivitas log tercatat.</div>
        @endforelse
    </div>
</div>

<div class="cc-card">
    <form method="GET" action="{{ route('admin.server.logs') }}" class="flex-center mb-3" style="flex-wrap: wrap;">
        <select name="service" class="form-control" style="max-width: 210px;">
            <option value="">Semua service</option>
            @foreach($services as $svc)
                <option value="{{ $svc }}" {{ request('service') === $svc ? 'selected' : '' }}>{{ $svc }}</option>
            @endforeach
        </select>
        <select name="level" class="form-control" style="max-width: 170px;">
            <option value="">Semua tingkat</option>
            @foreach(['ok', 'info', 'warn', 'error'] as $lvl)
                <option value="{{ $lvl }}" {{ request('level') === $lvl ? 'selected' : '' }}>{{ strtoupper($lvl) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm">Filter</button>
    </form>

    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Service</th>
                    <th>Tingkat</th>
                    <th>Pesan</th>
                    <th>Payload</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-xs text-muted">{{ $log->created_at?->format('d M, H:i:s') }}</td>
                        <td><strong>{{ $log->service }}</strong></td>
                        <td>
                            <x-status-badge :color="$log->level === 'ok' ? 'green' : ($log->level === 'error' ? 'red' : ($log->level === 'warn' ? 'yellow' : 'blue'))">
                                {{ strtoupper($log->level) }}
                            </x-status-badge>
                        </td>
                        <td class="text-sm">{{ $log->message }}</td>
                        <td>
                            @if($log->payload)
                                <button type="button" class="btn btn-sm" data-modal-open="modal-log-{{ $log->id }}">JSON</button>
                                <x-modal id="modal-log-{{ $log->id }}" title="Payload {{ $log->action }}">
                                    <pre class="console-box" style="margin: 0;">{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                </x-modal>
                            @else
                                <span class="text-xs text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada data log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-2">{{ $logs->links() }}</div>
</div>
@endsection
