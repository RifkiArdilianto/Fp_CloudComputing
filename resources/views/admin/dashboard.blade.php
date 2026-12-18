@extends('layouts.app')
@section('title', 'Ringkasan — cloudcuy')
@section('page_title', 'Ringkasan')

@section('content')
<div class="heading">
    <div><h1>Ringkasan</h1><p>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p></div>
    <a class="btn btn-primary" href="{{ route('admin.orders-packages.index') }}">Cek {{ $pendingProofInvoices->count() }} pembayaran</a>
</div>
<div class="cc-card peach grid-4 stat-strip mb-3">
    <div>Pelanggan<strong>{{ $totalClients }}</strong><small>{{ $activeClients }} aktif</small></div>
    <div>Layanan aktif<strong>{{ $activeHosting+$activeVps }}</strong><small>{{ $activeHosting }} hosting, {{ $activeVps }} VPS</small></div>
    <div>Masuk bulan ini<strong>Rp{{ number_format($paidThisMonth,0,',','.') }}</strong><small>dari Rp{{ number_format($totalBilledThisMonth,0,',','.') }} tagihan</small></div>
    <div>Perlu dicek<strong>{{ $pendingProofInvoices->count() }}</strong><small>bukti pembayaran</small></div>
</div>
<div class="grid-2">
    <div class="cc-card stack">
        <div class="flex-between">
            <h3>Beban server</h3>
            @if($metrics)
                <x-status-badge :color="($metrics['driver'] ?? '') === 'mock' ? 'yellow' : 'green'">{{ ($metrics['driver'] ?? '') === 'mock' ? 'Simulasi' : 'Terhubung' }}</x-status-badge>
            @endif
        </div>
        @include('partials.metrics',['cards'=>false])
        <a href="{{ route('admin.server.index') }}">Lihat detail server</a>
    </div>
    <div class="cc-card">
        <h3 class="mb-2">Service</h3>
        @foreach($metrics['services'] ?? [] as $service)
            @continue($service['status'] === 'standby')
            <div class="row rule">
                <div><strong>{{ $service['name'] }}</strong><br><small>{{ $service['subtitle'] }}</small></div>
                <x-status-badge :color="$service['status'] === 'running' ? 'green' : 'yellow'">{{ $service['status'] === 'running' ? 'Jalan' : $service['status'] }}</x-status-badge>
            </div>
        @endforeach
    </div>
    <div class="cc-card">
        <h3>Pendapatan per bulan</h3>
        <div class="chart">
            @foreach($revenue as $month=>$amount)
                <div><strong>{{ number_format($amount/1000,0,',','.') }} rb</strong><i style="height:{{ 150*$amount/max(1,$revenue->max()) }}px"></i>{{ $month }}</div>
            @endforeach
        </div>
        <p>Dalam ribu rupiah. {{ now()->locale('id')->translatedFormat('F') }} dihitung sampai hari ini.</p>
    </div>
    <div class="cc-card">
        <h3 class="mb-2">Butuh tindakan</h3>
        @forelse($pendingProofInvoices->concat($unpaidInvoices)->concat($suspendedServices) as $item)
            <div class="row">
                <div><strong>{{ $item->user?->name }}</strong><br>
                    <small>
                        @if($item->status === 'pending_verification') Bukti bayar Rp{{ number_format($item->amount,0,',','.') }} belum dicek
                        @elseif($item->status === 'suspended') Layanan ditangguhkan
                        @else Tagihan jatuh tempo {{ $item->due_at?->locale('id')->translatedFormat('j F Y') }}
                        @endif
                    </small>
                </div>
                @if($item->status === 'pending_verification')
                    <a class="btn btn-sm" href="{{ route('admin.orders-packages.index') }}">Cek</a>
                @elseif($item->user)
                    <a class="btn btn-sm" href="{{ route('admin.clients.show',$item->user) }}">Lihat</a>
                @endif
            </div>
        @empty
            <p>Semua beres.</p>
        @endforelse
    </div>
</div>
@endsection
