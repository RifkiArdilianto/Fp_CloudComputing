@extends('layouts.app')

@section('title', 'Ringkasan Admin — cloudcuy')
@section('page_title', 'Ringkasan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Ringkasan</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    @if($pendingProofInvoices->count() > 0)
        <a href="{{ route('admin.orders-packages.index') }}" class="btn btn-primary btn-sm">
            Cek {{ $pendingProofInvoices->count() }} pembayaran
        </a>
    @endif
</div>

<div class="grid-4">
    <x-stat-card label="Pelanggan" :value="$totalClients" :hint="$activeClients . ' aktif'" />
    <x-stat-card label="Layanan aktif" :value="$activeHosting + $activeVps" :hint="$activeHosting . ' hosting, ' . $activeVps . ' VPS'" />
    <x-stat-card label="Masuk bulan ini" :value="'Rp' . number_format($paidThisMonth, 0, ',', '.')" :hint="'dari Rp' . number_format($totalBilledThisMonth, 0, ',', '.') . ' tagihan'" />
    <x-stat-card label="Perlu dicek" :value="$pendingProofInvoices->count()" hint="bukti pembayaran" :badgeColor="$pendingProofInvoices->count() > 0 ? 'yellow' : 'green'" :badge="$pendingProofInvoices->count() > 0 ? 'Pending' : 'Aman'" />
</div>

<div class="grid-2 mt-3" style="align-items: start;">
    <div class="cc-card">
        <div class="flex-between mb-2">
            <h3 style="margin: 0;">Beban server</h3>
            <x-status-badge color="green">Normal</x-status-badge>
        </div>
        <x-progress-quota label="CPU" :used="$metrics['cpu_percent'] ?? 23" :total="100" unit="%" class="mb-2" />
        <x-progress-quota label="RAM" :used="round(($metrics['ram_used_mb'] ?? 1740) / 1024, 1)" :total="round(($metrics['ram_total_mb'] ?? 3072) / 1024, 1)" unit="GB" class="mb-2" />
        <x-progress-quota label="Disk" :used="$metrics['disk_used_gb'] ?? 14.2" :total="$metrics['disk_total_gb'] ?? 40" unit="GB" class="mb-3" />
        <a href="{{ route('admin.server.index') }}" class="btn btn-sm">Lihat detail server</a>
    </div>

    <div class="cc-card">
        <h3 style="margin: 0 0 12px;">Service inti</h3>
        <div style="display: grid; gap: 10px;" class="text-sm">
            @foreach($metrics['services'] ?? [] as $svc)
                <div class="flex-between" style="padding-bottom: 8px; border-bottom: 1px solid #E5E7EB;">
                    <div>
                        <strong>{{ $svc['name'] }}</strong>
                        <div class="text-xs text-muted">{{ $svc['subtitle'] }}</div>
                    </div>
                    <x-status-badge :color="$svc['status'] === 'running' ? 'green' : 'yellow'">
                        {{ $svc['status'] === 'running' ? 'Jalan' : 'Standby' }}
                    </x-status-badge>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="cc-card mt-3">
    <h3 style="margin: 0 0 12px;">Butuh tindakan</h3>
    @if($pendingProofInvoices->isEmpty() && $unpaidInvoices->isEmpty() && $suspendedServices->isEmpty())
        <p class="text-sm text-muted" style="margin: 0;">Semua layanan dan pembayaran aman, belum ada tindakan mendesak.</p>
    @else
        <div style="display: grid; gap: 10px;" class="text-sm">
            @foreach($pendingProofInvoices as $inv)
                <div class="flex-between cc-card-flat" style="padding: 10px 14px;">
                    <div>
                        <strong>{{ $inv->user?->name }}</strong>
                        <span class="text-muted">— Bukti bayar Rp{{ number_format($inv->amount, 0, ',', '.') }} ({{ $inv->invoice_number }}) belum dicek</span>
                    </div>
                    <a href="{{ route('admin.orders-packages.index') }}" class="btn btn-primary btn-sm">Cek</a>
                </div>
            @endforeach
            @foreach($unpaidInvoices as $inv)
                <div class="flex-between cc-card-flat" style="padding: 10px 14px;">
                    <div>
                        <strong>{{ $inv->user?->name }}</strong>
                        <span class="text-muted">— Tagihan {{ $inv->invoice_number }} jatuh tempo {{ $inv->due_at?->format('d M') }}</span>
                    </div>
                    <a href="{{ route('admin.clients.show', $inv->user_id) }}" class="btn btn-sm">Lihat</a>
                </div>
            @endforeach
            @foreach($suspendedServices as $svc)
                <div class="flex-between cc-card-flat" style="padding: 10px 14px;">
                    <div>
                        <strong>{{ $svc->user?->name }}</strong>
                        <span class="text-muted">— Layanan {{ $svc->label }} ditangguhkan</span>
                    </div>
                    <a href="{{ route('admin.clients.show', $svc->user_id) }}" class="btn btn-sm">Lihat</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
