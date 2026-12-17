@extends('layouts.app')

@section('title', 'Ringkasan — cloudcuy User')
@section('page_title', 'Ringkasan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Halo, {{ explode(' ', $user->name)[0] }}</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">
            @if($hostingService)
                Layanan aktif sampai {{ $hostingService->expires_at?->format('d F Y') ?? '-' }}.
            @else
                Belum ada layanan aktif.
            @endif
        </p>
    </div>
    <a href="{{ route('packages.hosting') }}" class="btn btn-primary btn-sm">Tambah layanan</a>
</div>

<div class="grid-2 mb-3">
    @if($hostingService)
        @php
            $pkg = $hostingService->package;
            $diskUsedGb = round($hostingService->disk_used_mb / 1024, 1);
            $diskTotalGb = round(($pkg?->disk_mb ?? 1024) / 1024, 1);
        @endphp
        <div class="cc-card">
            <div class="flex-between mb-2">
                <div>
                    <h3 style="margin: 0;">{{ $hostingService->label }}</h3>
                    <div class="text-xs text-muted">Web hosting, {{ $domains->count() }} website online</div>
                </div>
                <x-status-badge :color="$hostingService->status === 'active' ? 'green' : 'red'">
                    {{ $hostingService->status === 'active' ? 'Aktif' : ucfirst($hostingService->status) }}
                </x-status-badge>
            </div>
            <x-progress-quota label="Disk" :used="$diskUsedGb" :total="$diskTotalGb" unit="GB" class="mb-2" />
            <x-progress-quota label="Website" :used="$domains->count()" :total="$pkg?->max_websites ?? 1" class="mb-2" />
            <x-progress-quota label="Database" :used="$databasesCount" :total="$pkg?->max_databases ?? 1" class="mb-3" />
            <div class="flex-center">
                <a href="{{ route('client.files.index') }}" class="btn btn-sm">Upload file</a>
                <a href="{{ route('client.websites.index') }}" class="btn btn-primary btn-sm">Kelola website</a>
            </div>
        </div>
    @endif

    @if($vpsEnabled && $vpsContainer)
        <div class="cc-card">
            <div class="flex-between mb-2">
                <div>
                    <h3 style="margin: 0;">{{ $vpsService?->label ?? $vpsContainer->container_name }}</h3>
                    <div class="text-xs text-muted">VPS {{ $vpsContainer->os_image }}, {{ $vpsContainer->ip_address }}</div>
                </div>
                <x-status-badge :color="$vpsContainer->status === 'running' ? 'green' : 'red'">
                    {{ $vpsContainer->status === 'running' ? 'Menyala' : ucfirst($vpsContainer->status) }}
                </x-status-badge>
            </div>
            <x-progress-quota label="RAM" :used="$vpsContainer->ram_used_mb" :total="$vpsContainer->ram_mb" unit="MB" class="mb-2" />
            <x-progress-quota label="Disk" :used="round($vpsContainer->disk_used_mb / 1024, 1)" :total="$vpsContainer->disk_gb" unit="GB" class="mb-2" />
            <x-progress-quota label="CPU" :used="$vpsContainer->cpu_percent" :total="100" unit="%" class="mb-3" />
            <a href="{{ route('client.vps.index') }}" class="btn btn-primary btn-sm">Kelola VPS</a>
        </div>
    @endif
</div>

<div class="grid-2" style="align-items: start;">
    <div class="cc-card">
        <div class="flex-between mb-2">
            <h3 style="margin: 0;">Website kamu</h3>
            <a href="{{ route('client.websites.index') }}" class="text-xs" style="font-weight: 700; text-decoration: underline;">Lihat semua</a>
        </div>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Alamat</th>
                        <th>Disk</th>
                        <th>SSL</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($domains as $dom)
                        <tr>
                            <td><a href="{{ route('client.websites.show', $dom) }}" style="font-weight: 700; text-decoration: underline;">{{ $dom->domain }}</a></td>
                            <td>{{ $dom->disk_used_mb }} MB</td>
                            <td><x-status-badge :color="$dom->ssl_status === 'active' ? 'green' : 'yellow'">{{ $dom->ssl_status === 'active' ? 'Aktif' : 'Pending' }}</x-status-badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Belum ada website.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="cc-card">
        <h3 style="margin: 0 0 8px;">Tagihan berikutnya</h3>
        @if($nextInvoice)
            <div style="font-size: 1.8rem; font-weight: 800;">Rp{{ number_format($nextInvoice->amount, 0, ',', '.') }}</div>
            <p class="text-sm text-muted mt-1">{{ $nextInvoice->description }} • jatuh tempo {{ $nextInvoice->due_at?->format('d F Y') }}</p>
            <a href="{{ route('checkout.pay', $nextInvoice->invoice_number) }}" class="btn btn-primary btn-sm mt-2">Bayar sekarang</a>
        @else
            <p class="text-sm text-muted" style="margin: 0;">Tidak ada tagihan yang belum dibayar. Semua beres!</p>
        @endif
    </div>
</div>
@endsection
