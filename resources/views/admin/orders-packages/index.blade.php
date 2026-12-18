@extends('layouts.app')

@section('title', 'Pesanan & Paket — cloudcuy Admin')
@section('page_title', 'Pesanan dan paket')

@section('content')
@if(request()->filled('paket'))
    @include('admin.orders-packages.form',['package'=>$packages->firstWhere('id',(int) request('paket'))])
@else
<div class="heading">
    <div>
        <h1>Pesanan dan paket</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Cek pembayaran masuk dan atur paket yang dijual.</p>
    </div>
</div>

@if($pendingInvoices->isNotEmpty())
    <div style="display: grid; gap: 14px;" class="mb-3">
        @foreach($pendingInvoices as $inv)
            <div class="cc-card">
                <div class="flex-between" style="flex-wrap: wrap;">
                    <div class="flex-center">
                        @if($inv->payment_proof_path)
                            <button type="button" class="proof" data-modal-open="modal-proof-{{ $inv->id }}">
                                <x-icon name="proof" /> Bukti bayar
                            </button>
                        @else
                            <div class="proof"><x-icon name="proof" />Tanpa lampiran</div>
                        @endif
                        <div>
                            <div class="flex-center">
                                <strong>{{ $inv->user?->name }}, Rp{{ number_format($inv->amount, 0, ',', '.') }}</strong>
                                <x-status-badge color="yellow">Perlu dicek</x-status-badge>
                            </div>
                            <div class="mt-1">
                                {{ $inv->invoice_number }} • {{ $inv->description }} • via {{ strtoupper($inv->payment_method ?? 'QRIS') }}
                            </div>
                        </div>
                    </div>

                    <div class="flex-center">
                        <form action="{{ route('admin.orders-packages.reject', $inv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn">Tolak</button>
                        </form>
                        <form action="{{ route('admin.orders-packages.approve', $inv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Terima dan aktifkan</button>
                        </form>
                    </div>
                </div>
            </div>

            @if($inv->payment_proof_path)
                <x-modal id="modal-proof-{{ $inv->id }}" title="Bukti Bayar {{ $inv->invoice_number }}" maxWidth="680px">
                    @if(str_ends_with(strtolower($inv->payment_proof_path), '.pdf'))
                        <a class="btn" target="_blank" href="{{ asset('storage/'.$inv->payment_proof_path) }}">Buka PDF</a>
                    @else
                        <img src="{{ asset('storage/' . $inv->payment_proof_path) }}" alt="Bukti bayar" style="width: 100%; border-radius: 10px; border: 2px solid #111;">
                    @endif
                </x-modal>
            @endif
        @endforeach
    </div>
@endif

<div class="mb-3">
    <h3 style="margin: 0 0 12px;">Tagihan terbaru</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Tagihan</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Jumlah</th><th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $inv)
                    <tr>
                        <td><strong>{{ $inv->invoice_number }}</strong></td>
                        <td>{{ $inv->user?->name }}</td>
                        <td class="text-sm text-muted">{{ $inv->order?->package?->name ?? $inv->description }}</td>
                        <td>Rp{{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td>{{ $inv->paid_at ? 'Dibayar '.$inv->paid_at->locale('id')->translatedFormat('j M') : 'Jatuh tempo '.$inv->due_at?->locale('id')->translatedFormat('j M') }}</td>
                        <td>
                            <x-status-badge :color="$inv->status === 'paid' ? 'green' : 'yellow'">
                                {{ $inv->status === 'paid' ? 'Lunas' : ($inv->status === 'pending_verification' ? 'Perlu dicek' : 'Belum bayar') }}
                            </x-status-badge>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div>
    <div class="flex-between mb-2">
        <h3>Paket yang dijual</h3>
        <a class="btn btn-sm" href="{{ route('admin.orders-packages.index',['paket'=>'baru']) }}"><x-icon name="plus" /> Tambah paket</a>
    </div>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Paket</th>
                    <th>Jenis</th>
                    <th>Isi</th>
                    <th>Harga / bulan</th>
                    <th>Pelanggan aktif</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($packages as $pkg)
                    <tr>
                        <td><strong>{{ $pkg->name }}</strong></td>
                        <td>{{ $pkg->type === 'hosting' ? 'Hosting' : 'VPS' }}</td>
                        <td class="text-sm">
                            @if($pkg->type === 'hosting')
                                {{ $pkg->max_websites }} website, {{ round($pkg->disk_mb / 1024, 1) }} GB
                            @else
                                {{ $pkg->ram_mb }} MB RAM, {{ round($pkg->disk_mb / 1024) }} GB
                            @endif
                        </td>
                        <td>Rp{{ number_format($pkg->price_monthly, 0, ',', '.') }}</td>
                        <td>{{ $pkg->active_clients_count }}</td>
                        <td><a class="btn btn-sm" href="{{ route('admin.orders-packages.index',['paket'=>$pkg->id]) }}">Ubah</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
