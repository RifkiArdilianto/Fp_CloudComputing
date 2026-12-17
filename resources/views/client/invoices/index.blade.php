@extends('layouts.app')

@section('title', 'Tagihan — cloudcuy User')
@section('page_title', 'Tagihan')

@section('content')
<h1 style="margin: 0 0 16px; font-size: 1.6rem; font-weight: 800;">Tagihan</h1>

@if($activeInvoice)
    <div class="cc-card mb-3" style="background: #FEF9C3;">
        <div class="flex-between" style="flex-wrap: wrap;">
            <div>
                <div class="text-xs text-muted">{{ $activeInvoice->invoice_number }}, jatuh tempo {{ $activeInvoice->due_at?->format('d F Y') }}</div>
                <div style="font-size: 1.8rem; font-weight: 800;">Rp{{ number_format($activeInvoice->amount, 0, ',', '.') }}</div>
            </div>
            @if($activeInvoice->status === 'pending_verification')
                <a href="{{ route('checkout.status', $activeInvoice->invoice_number) }}" class="btn btn-sm">Menunggu verifikasi</a>
            @else
                <a href="{{ route('checkout.pay', $activeInvoice->invoice_number) }}" class="btn btn-primary btn-sm">Bayar sekarang</a>
            @endif
        </div>
    </div>
@endif

<div class="cc-card mb-3">
    <h3 style="margin: 0 0 12px;">Langganan</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Jenis</th>
                    <th>Perpanjang</th>
                    <th>Harga / bulan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $svc)
                    <tr>
                        <td><strong>{{ $svc->label }}</strong></td>
                        <td>{{ strtoupper($svc->type) }}</td>
                        <td>{{ $svc->expires_at?->format('d M Y') ?? '-' }}</td>
                        <td>Rp{{ number_format($svc->package?->price_monthly ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada langganan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card">
    <h3 style="margin: 0 0 12px;">Riwayat tagihan</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Tagihan</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr>
                        <td><strong>{{ $inv->invoice_number }}</strong></td>
                        <td>{{ $inv->created_at?->format('d M Y') }}</td>
                        <td>Rp{{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td>
                            <x-status-badge :color="$inv->status === 'paid' ? 'green' : ($inv->status === 'pending_verification' ? 'yellow' : 'red')">
                                {{ $inv->status === 'paid' ? 'Lunas' : ($inv->status === 'pending_verification' ? 'Dicek' : 'Belum bayar') }}
                            </x-status-badge>
                        </td>
                        <td><a href="{{ route('client.invoices.show', $inv) }}" class="btn btn-sm">Lihat</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada riwayat tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
