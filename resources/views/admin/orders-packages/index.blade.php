@extends('layouts.app')

@section('title', 'Pesanan & Paket — cloudcuy Admin')
@section('page_title', 'Pesanan dan paket')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Pesanan dan paket</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Cek pembayaran masuk dan atur paket yang dijual.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-modal-open="modal-add-package">+ Tambah paket</button>
</div>

@if($pendingInvoices->isNotEmpty())
    <div style="display: grid; gap: 14px;" class="mb-3">
        @foreach($pendingInvoices as $inv)
            <div class="cc-card" style="background: #FEF9C3;">
                <div class="flex-between" style="flex-wrap: wrap;">
                    <div class="flex-center">
                        @if($inv->payment_proof_path)
                            <button type="button" class="btn btn-sm" data-modal-open="modal-proof-{{ $inv->id }}">
                                Lihat Bukti Bayar
                            </button>
                        @endif
                        <div>
                            <div class="flex-center">
                                <strong>{{ $inv->user?->name }}, Rp{{ number_format($inv->amount, 0, ',', '.') }}</strong>
                                <x-status-badge color="yellow">Perlu dicek</x-status-badge>
                            </div>
                            <div class="text-xs text-muted mt-1">
                                {{ $inv->invoice_number }} • {{ $inv->description }} • via {{ strtoupper($inv->payment_method ?? 'QRIS') }}
                            </div>
                        </div>
                    </div>

                    <div class="flex-center">
                        <form action="{{ route('admin.orders-packages.reject', $inv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                        </form>
                        <form action="{{ route('admin.orders-packages.approve', $inv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-green btn-sm">Terima &amp; aktifkan</button>
                        </form>
                    </div>
                </div>
            </div>

            @if($inv->payment_proof_path)
                <x-modal id="modal-proof-{{ $inv->id }}" title="Bukti Bayar {{ $inv->invoice_number }}" maxWidth="680px">
                    <img src="{{ asset('storage/' . $inv->payment_proof_path) }}" alt="Bukti bayar" style="width: 100%; border-radius: 10px; border: 2px solid #111;">
                </x-modal>
            @endif
        @endforeach
    </div>
@endif

<div class="cc-card mb-3">
    <h3 style="margin: 0 0 12px;">Tagihan terbaru</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Tagihan</th>
                    <th>Pelanggan</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $inv)
                    <tr>
                        <td><strong>{{ $inv->invoice_number }}</strong></td>
                        <td>{{ $inv->user?->name }}</td>
                        <td class="text-sm text-muted">{{ $inv->description }}</td>
                        <td>Rp{{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td>
                            <x-status-badge :color="$inv->status === 'paid' ? 'green' : ($inv->status === 'pending_verification' ? 'yellow' : 'red')">
                                {{ $inv->status === 'paid' ? 'Lunas' : ($inv->status === 'pending_verification' ? 'Perlu dicek' : 'Belum bayar') }}
                            </x-status-badge>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card">
    <h3 style="margin: 0 0 12px;">Paket yang dijual</h3>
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
                        <td><x-status-badge :color="$pkg->type === 'hosting' ? 'green' : 'blue'">{{ strtoupper($pkg->type) }}</x-status-badge></td>
                        <td class="text-sm">
                            @if($pkg->type === 'hosting')
                                {{ $pkg->max_websites }} website, {{ round($pkg->disk_mb / 1024, 1) }} GB
                            @else
                                {{ $pkg->ram_mb }} MB RAM, {{ round($pkg->disk_mb / 1024) }} GB
                            @endif
                        </td>
                        <td>Rp{{ number_format($pkg->price_monthly, 0, ',', '.') }}</td>
                        <td>{{ $pkg->active_clients_count }}</td>
                        <td><button type="button" class="btn btn-sm" data-modal-open="modal-edit-pkg-{{ $pkg->id }}">Ubah</button></td>
                    </tr>

                    <x-modal id="modal-edit-pkg-{{ $pkg->id }}" title="Ubah Paket {{ $pkg->name }}">
                        <form action="{{ route('admin.packages.update', $pkg) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Nama paket</label>
                                    <input type="text" name="name" value="{{ $pkg->name }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Jenis</label>
                                    <select name="type" class="form-control">
                                        <option value="hosting" {{ $pkg->type === 'hosting' ? 'selected' : '' }}>Web hosting</option>
                                        <option value="vps" {{ $pkg->type === 'vps' ? 'selected' : '' }}>VPS</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Harga / bulan (Rp)</label>
                                    <input type="number" name="price_monthly" value="{{ $pkg->price_monthly }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Disk (MB)</label>
                                    <input type="number" name="disk_mb" value="{{ $pkg->disk_mb }}" class="form-control" required>
                                </div>
                            </div>
                            <div class="grid-3">
                                <div class="form-group">
                                    <label class="form-label">Maks Website</label>
                                    <input type="number" name="max_websites" value="{{ $pkg->max_websites }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Maks Database</label>
                                    <input type="number" name="max_databases" value="{{ $pkg->max_databases }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Maks FTP</label>
                                    <input type="number" name="max_ftp_accounts" value="{{ $pkg->max_ftp_accounts }}" class="form-control" required>
                                </div>
                            </div>
                            <label class="flex-center mb-3 text-sm" style="gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="is_visible" value="1" {{ $pkg->is_visible ? 'checked' : '' }}>
                                <span>Tampilkan di website jualan</span>
                            </label>
                            <button type="submit" class="btn btn-primary btn-block">Simpan paket</button>
                        </form>
                    </x-modal>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<x-modal id="modal-add-package" title="Tambah Paket Baru">
    <form action="{{ route('admin.packages.store') }}" method="POST">
        @csrf
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Nama paket</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Cuy Sultan" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-control">
                    <option value="hosting">Web hosting</option>
                    <option value="vps">VPS</option>
                </select>
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Harga / bulan (Rp)</label>
                <input type="number" name="price_monthly" value="25000" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Disk (MB)</label>
                <input type="number" name="disk_mb" value="3072" class="form-control" required>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Maks Website</label>
                <input type="number" name="max_websites" value="3" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Maks Database</label>
                <input type="number" name="max_databases" value="3" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Maks FTP</label>
                <input type="number" name="max_ftp_accounts" value="3" class="form-control" required>
            </div>
        </div>
        <label class="flex-center mb-3 text-sm" style="gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_visible" value="1" checked>
            <span>Tampilkan di website jualan</span>
        </label>
        <button type="submit" class="btn btn-primary btn-block">Simpan paket</button>
    </form>
</x-modal>
@endsection
