@extends('layouts.app')
@section('title', 'Detail tagihan — cloudcuy')
@section('page_title', 'Detail tagihan')

@section('content')
@php
    $paid = $invoice->status === 'paid';
    $amount = 'Rp'.number_format($invoice->amount,0,',','.');
    $date = $invoice->paid_at ?? $invoice->created_at;
@endphp
<div class="heading">
    <div>
        <h1>Tagihan {{ $invoice->invoice_number }}</h1>
        <p>{{ $paid ? 'Dibayar' : 'Dibuat' }} {{ $date?->locale('id')->translatedFormat('j F Y') }}.</p>
    </div>
    <button class="btn btn-primary" onclick="window.print()">Unduh PDF</button>
</div>
<a class="back" href="{{ route('client.invoices.index') }}">Kembali ke Tagihan</a>
<div class="cc-card invoice">
    <div class="flex-between">
        <x-logo />
        <span class="stamp {{ $paid ? 'mint' : 'yellow' }}">{{ $paid ? 'LUNAS' : ($invoice->status === 'pending_verification' ? 'DICEK' : 'BELUM BAYAR') }}</span>
    </div>
    <div class="grid-3">
        <div>Untuk<br><strong>{{ $invoice->user->name }}</strong><br>{{ $invoice->user->email }}</div>
        <div>Tanggal<br><strong>{{ $date?->locale('id')->translatedFormat('j F Y') }}</strong></div>
        <div>Dibayar lewat<br><strong>{{ $invoice->payment_method === 'bank_transfer' ? 'Transfer bank' : strtoupper($invoice->payment_method ?? '—') }}</strong></div>
    </div>
    <div style="overflow:auto">
        <table class="cc-table">
            <thead><tr><th>Layanan</th><th>Masa aktif</th><th class="end">Harga</th></tr></thead>
            <tbody><tr>
                <td>{{ $invoice->description }}</td>
                <td>{{ $invoice->order ? $invoice->order->duration_months.' bulan' : $invoice->service?->expires_at?->locale('id')->translatedFormat('j M Y') ?? '—' }}</td>
                <td class="end">{{ $amount }}</td>
            </tr></tbody>
        </table>
        <div class="flex-between mt-2"><h4>Total</h4><h2>{{ $amount }}</h2></div>
    </div>
</div>
@endsection
