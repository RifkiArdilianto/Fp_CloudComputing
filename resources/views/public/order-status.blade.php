@extends('layouts.public')

@section('title', 'Status Pesanan ' . $invoice->invoice_number . ' — cloudcuy')

@section('content')
<section style="padding: 40px 0;">
    <div class="container" style="max-width: 820px;">
        <h1 style="margin: 0; font-size: 1.9rem; font-weight: 800;">
            {{ $invoice->status === 'paid' ? 'Layanan sudah aktif!' : 'Bukti bayar sudah masuk' }}
        </h1>
        <p class="text-muted text-sm mt-1">
            {{ $invoice->status === 'paid' ? 'Panel hosting kamu sudah siap dipakai.' : 'Tinggal nunggu admin ngecek. Kabarnya dikirim lewat email.' }}
        </p>

        <div class="grid-2 mt-3" style="align-items: start;">
            <div class="cc-card">
                <div style="display: grid; gap: 12px;" class="text-sm">
                    <div><x-status-badge color="green">1. Pesanan dibuat</x-status-badge> <span class="text-muted">{{ $invoice->created_at?->format('d M Y, H:i') }}</span></div>
                    <div><x-status-badge color="green">2. Bukti bayar dikirim</x-status-badge> <span class="text-muted">{{ $invoice->updated_at?->format('d M Y, H:i') }}</span></div>
                    <div>
                        <x-status-badge :color="$invoice->status === 'paid' ? 'green' : 'yellow'">3. Dicek admin</x-status-badge>
                        <div class="text-xs text-muted mt-1">Admin mencocokkan bukti dengan uang yang masuk.</div>
                    </div>
                    <div>
                        <x-status-badge :color="$invoice->status === 'paid' ? 'green' : 'gray'">4. Layanan aktif</x-status-badge>
                        <div class="text-xs text-muted mt-1">Panel langsung bisa dipakai.</div>
                    </div>
                </div>
            </div>

            <div class="cc-card">
                <div class="flex-between mb-2">
                    <strong>Pesanan {{ $invoice->invoice_number }}</strong>
                    <x-status-badge :color="$invoice->status === 'paid' ? 'green' : 'yellow'">
                        {{ $invoice->status === 'paid' ? 'Lunas' : 'Sedang dicek' }}
                    </x-status-badge>
                </div>
                <div class="text-sm" style="display: grid; gap: 6px;">
                    <div>Paket: <strong>{{ $invoice->order?->package?->name ?? '-' }}</strong></div>
                    <div>Lama: <strong>{{ $invoice->order?->duration_months ?? 1 }} bulan</strong></div>
                    <div>Target: <strong class="font-mono">{{ $invoice->order?->target_domain ?? $invoice->order?->vps_hostname ?? '-' }}</strong></div>
                    <div>Total: <strong>Rp{{ number_format($invoice->amount, 0, ',', '.') }}</strong></div>
                </div>
                <div class="flex-center mt-3">
                    <a href="{{ route('client.dashboard') }}" class="btn btn-primary btn-sm">Buka panel</a>
                    <a href="{{ route('help.index') }}" class="btn btn-sm">Tanya admin</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
