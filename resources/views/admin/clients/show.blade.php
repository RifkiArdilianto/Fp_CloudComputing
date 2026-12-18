@extends('layouts.app')

@section('title', $client->name . ' — Pelanggan')
@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="heading">
    <div>

        <h1>{{ $client->name }}</h1>
        <p class="text-sm text-muted" style="margin: 0;">Pelanggan sejak {{ $client->created_at?->locale('id')->translatedFormat('j F Y') }}</p>
    </div>
    <a href="{{ route('admin.tickets.index') }}" class="btn">Lihat tiket</a>
</div>

<a class="back" href="{{ route('admin.clients.index') }}">Kembali ke Pelanggan</a>
@php
    $hosting = $client->services->firstWhere('type','hosting');
    $next = $client->invoices->whereIn('status',['unpaid','overdue'])->sortBy('due_at')->first();
@endphp
<div class="split detail">
    <div class="cc-card">
        <div class="flex-between mb-2">
            <h3 style="margin: 0;">Data pelanggan</h3>
            <x-status-badge :color="$client->status === 'active' ? 'green' : 'red'">
                {{ $client->status === 'active' ? 'Aktif' : ucfirst($client->status) }}
            </x-status-badge>
        </div>
        <div class="row">Email<strong>{{ $client->email }}</strong></div>
        <div class="row">WhatsApp<strong>{{ $client->phone ?: '—' }}</strong></div>
        <div class="row">Disk hosting<strong>{{ $hosting ? round($hosting->disk_used_mb/1024,1).' dari '.($hosting->package->disk_mb/1024).' GB' : '—' }}</strong></div>
        <div class="row">Tagihan berikutnya<strong>{{ $next?->due_at?->locale('id')->translatedFormat('j F Y') ?? '—' }}</strong></div>
    </div>

    <div class="cc-card">
        <h3 style="margin: 0 0 10px;">Aksi</h3>
        <form action="{{ route('admin.clients.update-package', $client) }}" method="POST" class="flex-center mb-3">
            @csrf
            @method('PATCH')
            <label for="pkg" class="form-label">Pindah paket</label>
            <select id="pkg" name="hosting_package_id" class="form-control">
                @foreach($packages as $pkg)
                    <option value="{{ $pkg->id }}" @selected($hosting?->hosting_package_id === $pkg->id)>{{ $pkg->name }} ({{ strtoupper($pkg->type) }})</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Simpan paket</button>
        </form>
        <form action="{{ route('admin.clients.reset-password', $client) }}" method="POST">
            @csrf
            <button type="submit" class="btn">Reset password</button>
        </form>
    </div>
</div>

<div class="mt-4">
    <h3 style="margin: 0 0 12px;">Layanan</h3>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Alamat</th>
                    <th>Aktif sampai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($client->services as $svc)
                    <tr>
                        <td><strong>{{ $svc->label }}</strong></td>
                        <td>{{ $svc->type === 'hosting' ? $client->domains->where('client_service_id',$svc->id)->pluck('domain')->join(', ') : $client->vpsContainers->where('client_service_id',$svc->id)->pluck('ip_address')->join(', ') }}</td>
                        <td>{{ $svc->expires_at?->locale('id')->translatedFormat('j M Y') ?? '-' }}</td>
                        <td><x-status-badge :color="$svc->status === 'active' ? 'green' : 'red'">{{ $svc->status === 'active' ? 'Aktif' : ucfirst($svc->status) }}</x-status-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada layanan aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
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
                        <td>{{ $inv->created_at?->locale('id')->translatedFormat('j M Y') }}</td>
                        <td>Rp{{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td><x-status-badge :color="$inv->status === 'paid' ? 'green' : 'yellow'">{{ $inv->status === 'paid' ? 'Lunas' : ($inv->status === 'pending_verification' ? 'Dicek' : 'Belum bayar') }}</x-status-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card mt-3 flex-between" >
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
