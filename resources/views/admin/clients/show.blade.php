@extends('layouts.app')

@section('title', $client->name . ' — Pelanggan')
@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <a href="{{ route('admin.clients.index') }}" class="text-sm text-muted">← Kembali ke Pelanggan</a>
        <h1 style="margin: 4px 0 0; font-size: 1.6rem; font-weight: 800;">{{ $client->name }}</h1>
        <p class="text-sm text-muted" style="margin: 0;">Pelanggan sejak {{ $client->created_at?->format('d F Y') }}</p>
    </div>
    <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm">Lihat tiket</a>
</div>

<div class="grid-2" style="align-items: start;">
    <div class="cc-card">
        <div class="flex-between mb-2">
            <h3 style="margin: 0;">Data pelanggan</h3>
            <x-status-badge :color="$client->status === 'active' ? 'green' : 'red'">
                {{ $client->status === 'active' ? 'Aktif' : ucfirst($client->status) }}
            </x-status-badge>
        </div>
        <div class="text-sm" style="display: grid; gap: 6px;">
            <div>Email: <strong>{{ $client->email }}</strong></div>
            <div>Username sistem: <code class="font-mono">{{ $client->username }}</code></div>
            <div>WhatsApp: <strong>{{ $client->phone ?: '-' }}</strong></div>
        </div>
    </div>

    <div class="cc-card">
        <h3 style="margin: 0 0 10px;">Aksi cepat</h3>
        <form action="{{ route('admin.clients.update-package', $client) }}" method="POST" class="flex-center mb-3">
            @csrf
            @method('PATCH')
            <select name="hosting_package_id" class="form-control">
                @foreach($packages as $pkg)
                    <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ strtoupper($pkg->type) }})</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm" style="white-space: nowrap;">Simpan paket</button>
        </form>
        <form action="{{ route('admin.clients.reset-password', $client) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm">Reset password</button>
        </form>
    </div>
</div>

<div class="cc-card mt-3">
    <h3 style="margin: 0 0 12px;">Layanan</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Jenis</th>
                    <th>Aktif sampai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($client->services as $svc)
                    <tr>
                        <td><strong>{{ $svc->label }}</strong></td>
                        <td>{{ strtoupper($svc->type) }}</td>
                        <td>{{ $svc->expires_at?->format('d M Y') ?? '-' }}</td>
                        <td><x-status-badge :color="$svc->status === 'active' ? 'green' : 'red'">{{ ucfirst($svc->status) }}</x-status-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada layanan aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card mt-3">
    <h3 style="margin: 0 0 12px;">Tagihan</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Tagihan</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($client->invoices as $inv)
                    <tr>
                        <td><strong>{{ $inv->invoice_number }}</strong></td>
                        <td>{{ $inv->created_at?->format('d M Y') }}</td>
                        <td>Rp{{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td><x-status-badge :color="$inv->status === 'paid' ? 'green' : 'yellow'">{{ ucfirst($inv->status) }}</x-status-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card mt-3 flex-between" style="background: var(--cc-danger-soft); flex-wrap: wrap;">
    <div>
        <strong>{{ $client->status === 'suspended' ? 'Aktifkan kembali pelanggan' : 'Tangguhkan pelanggan' }}</strong>
        <div class="text-xs text-muted">Website dan layanan berhenti sementara saat ditangguhkan, data tetap disimpan.</div>
    </div>
    <div class="flex-center">
        <form action="{{ route('admin.clients.toggle-suspend', $client) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm {{ $client->status === 'suspended' ? 'btn-green' : 'btn-danger' }}">
                {{ $client->status === 'suspended' ? 'Aktifkan' : 'Tangguhkan' }}
            </button>
        </form>
        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Hapus permanen pelanggan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
        </form>
    </div>
</div>
@endsection
