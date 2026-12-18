@extends('layouts.app')

@section('title', 'Tagihan — cloudcuy User')
@section('page_title', 'Tagihan')

@section('content')
<div class="heading"><div><h1>Tagihan</h1><p>{{ $activeInvoice ? 'Jatuh tempo '.$activeInvoice->due_at?->locale('id')->translatedFormat('j F Y').'.' : 'Semua tagihan sudah lunas.' }}</p></div></div>

@if($activeInvoice)
    <div class="cc-card mb-3 sky">
        <div class="flex-between" style="flex-wrap: wrap;">
            <div>
                <div class="text-sm text-muted">{{ $activeInvoice->invoice_number }}, jatuh tempo {{ $activeInvoice->due_at?->locale('id')->translatedFormat('j F Y') }}</div>
                <div class="amount">Rp{{ number_format($activeInvoice->amount, 0, ',', '.') }}</div>
            </div>
            @if($activeInvoice->status === 'pending_verification')
                <a href="{{ route('checkout.status', $activeInvoice->invoice_number) }}" class="btn btn-sm">Menunggu verifikasi</a>
            @else
                <a href="{{ route('checkout.pay', $activeInvoice->invoice_number) }}" class="btn btn-primary btn-lg">Bayar sekarang</a>
            @endif
        </div>
    </div>
@endif

<div class="mb-3">
    <h3 class="mb-2">Langganan</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Jenis</th>
                    <th>Perpanjang</th>
                    <th>Harga per bulan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $svc)
                    <tr>
                        <td><strong>{{ $svc->label }}</strong></td>
                        <td>{{ $svc->type === 'hosting' ? 'Web hosting' : 'VPS' }}</td>
                        <td>{{ $svc->expires_at?->locale('id')->translatedFormat('j M Y') ?? '-' }}</td>
                        <td>Rp{{ number_format($svc->package?->price_monthly ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada langganan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    <h3 class="mb-2">Riwayat</h3>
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
                        <td>{{ $inv->created_at?->locale('id')->translatedFormat('j M Y') }}</td>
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
