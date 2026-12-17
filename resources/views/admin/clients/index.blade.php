@extends('layouts.app')

@section('title', 'Pelanggan — cloudcuy Admin')
@section('page_title', 'Pelanggan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Pelanggan</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">{{ $clients->total() }} pelanggan terdaftar.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-modal-open="modal-add-client">+ Tambah Pelanggan</button>
</div>

<div class="cc-card mb-3">
    <form method="GET" action="{{ route('admin.clients.index') }}" class="flex-center" style="flex-wrap: wrap;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width: 280px;" placeholder="Cari nama atau email...">
        <select name="status" class="form-control" style="max-width: 170px;">
            <option value="">Semua status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu bayar</option>
            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
        </select>
        <select name="package_id" class="form-control" style="max-width: 190px;">
            <option value="">Semua paket</option>
            @foreach($packages as $pkg)
                <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm">Filter</button>
        @if(request()->hasAny(['q', 'status', 'package_id']))
            <a href="{{ route('admin.clients.index') }}" class="btn btn-sm">Reset</a>
        @endif
    </form>
</div>

<div class="cc-card">
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Disk terpakai</th>
                    <th>Aktif sampai</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    @php
                        $svcLabels = $client->services->pluck('label')->implode(', ') ?: '-';
                        $diskMb = $client->services->where('type', 'hosting')->sum('disk_used_mb');
                        $expiresAt = $client->services->first()?->expires_at?->format('d M Y') ?? '-';
                        $badgeColor = match($client->status) {
                            'active' => 'green',
                            'suspended' => 'red',
                            default => 'yellow',
                        };
                        $statusLabel = match($client->status) {
                            'active' => 'Aktif',
                            'suspended' => 'Ditangguhkan',
                            default => 'Menunggu bayar',
                        };
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $client->name }}</strong>
                            <div class="text-xs text-muted">{{ $client->email }}</div>
                        </td>
                        <td>{{ $svcLabels }}</td>
                        <td>{{ round($diskMb / 1024, 1) }} GB</td>
                        <td>{{ $expiresAt }}</td>
                        <td><x-status-badge :color="$badgeColor">{{ $statusLabel }}</x-status-badge></td>
                        <td><a href="{{ route('admin.clients.show', $client) }}" class="btn btn-sm">Kelola</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted" style="text-align: center; padding: 24px;">Belum ada pelanggan yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-2">{{ $clients->links() }}</div>
</div>

<x-modal id="modal-add-client" title="Tambah Pelanggan Manual">
    <form action="{{ route('admin.clients.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama lengkap</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="phone" class="form-control" placeholder="08xx">
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Password awal</label>
                <input type="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="form-group">
                <label class="form-label">Paket layanan</label>
                <select name="hosting_package_id" class="form-control" required>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ strtoupper($pkg->type) }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Domain utama / Hostname</label>
            <input type="text" name="target_domain" class="form-control" placeholder="contoh: kopisenja.my.id atau nama subdomain" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Buat Akun &amp; Provisioning</button>
    </form>
</x-modal>
@endsection
