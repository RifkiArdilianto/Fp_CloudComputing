@extends('layouts.app')

@section('title', 'Tagihan ' . $invoice->invoice_number . ' — cloudcuy User')
@section('page_title', 'Detail Tagihan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <a href="{{ route('client.invoices.index') }}" class="text-sm text-muted">← Kembali ke Tagihan</a>
        <h1 style="margin: 4px 0 0; font-size: 1.6rem; font-weight: 800;">Tagihan {{ $invoice->invoice_number }}</h1>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Unduh PDF</button>
</div>

<div class="cc-card" style="max-width: 720px;">
    <div class="flex-between mb-3" style="padding-bottom: 14px; border-bottom: 2px solid var(--cc-border);">
        <div class="brand-logo">
            <span class="brand-mark">cc</span>
            <span>cloudcuy</span>
        </div>
        <x-status-badge :color="$invoice->status === 'paid' ? 'green' : 'yellow'">
            {{ $invoice->status === 'paid' ? 'LUNAS' : strtoupper($invoice->status) }}
        </x-status-badge>
    </div>

    <div class="grid-2 text-sm mb-3">
        <div>
            <div class="text-muted">Untuk</div>
            <strong>{{ $invoice->user?->name }}</strong>
            <div class="text-muted">{{ $invoice->user?->email }}</div>
        </div>
        <div style="text-align: right;">
            <div class="text-muted">Tanggal</div>
            <strong>{{ $invoice->created_at?->format('d F Y') }}</strong>
            <div class="text-muted">{{ $invoice->payment_method ? 'Dibayar lewat ' . strtoupper($invoice->payment_method) : '' }}</div>
        </div>
    </div>

    <div class="cc-table-wrap mb-3">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th style="text-align: right;">Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $invoice->description }}</td>
                    <td style="text-align: right;">Rp{{ number_format($invoice->amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Total</strong></td>
                    <td style="text-align: right;"><strong style="font-size: 1.2rem;">Rp{{ number_format($invoice->amount, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
