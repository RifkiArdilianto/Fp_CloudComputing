@extends('layouts.app')

@section('title', 'Database — cloudcuy User')
@section('page_title', 'Database')

@section('content')
@php
    $maxDb = $service?->package?->max_databases ?? 1;
@endphp

<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Database</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">{{ $databases->count() }} dari {{ $maxDb }} database MariaDB terpakai.</p>
    </div>
    <a href="/phpmyadmin" target="_blank" class="btn btn-sm">Buka phpMyAdmin</a>
</div>

@if(session('created_db'))
    @php $cdb = session('created_db'); @endphp
    <div class="cc-card mb-3" style="background: #FEF9C3;">
        <div class="flex-between mb-2">
            <strong>Password Database Baru (Hanya Ditampilkan Sekali!)</strong>
            <x-status-badge color="yellow">Simpan sekarang</x-status-badge>
        </div>
        <div class="grid-3 text-sm">
            <div>Database: <strong class="font-mono">{{ $cdb['db_name'] }}</strong></div>
            <div>User: <strong class="font-mono">{{ $cdb['db_user'] }}</strong></div>
            <div class="flex-center">
                <span>Password: <strong class="font-mono">{{ $cdb['db_password'] }}</strong></span>
                <button type="button" class="btn btn-sm" data-copy="{{ $cdb['db_password'] }}">Salin</button>
            </div>
        </div>
    </div>
@endif

<div class="cc-card mb-3">
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Database</th>
                    <th>User</th>
                    <th>Ukuran</th>
                    <th>Dipakai</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($databases as $db)
                    <tr>
                        <td class="font-mono"><strong>{{ $db->db_name }}</strong></td>
                        <td class="font-mono">{{ $db->db_user }}</td>
                        <td>{{ $db->size_mb }} MB</td>
                        <td class="text-sm text-muted">{{ $db->domain?->domain ?? '-' }}</td>
                        <td>
                            <form action="{{ route('client.databases.destroy', $db) }}" method="POST" onsubmit="return confirm('Hapus database {{ $db->db_name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada database MariaDB.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="grid-2" style="align-items: start;">
    <form action="{{ route('client.databases.store') }}" method="POST" class="cc-card">
        @csrf
        <h3 style="margin: 0 0 12px;">Buat database</h3>
        <div class="form-group">
            <label class="form-label">Nama database (awalan {{ $user->username }}_)</label>
            <input type="text" name="db_suffix" class="form-control" placeholder="contoh: toko" required>
        </div>
        <div class="form-group">
            <label class="form-label">Nama user (awalan {{ $user->username }}_)</label>
            <input type="text" name="user_suffix" class="form-control" placeholder="contoh: toko_u" required>
        </div>
        <div class="form-group">
            <label class="form-label">Hubungkan ke website (opsional)</label>
            <select name="domain_id" class="form-control">
                <option value="">-- Pilih website --</option>
                @foreach($domains as $dom)
                    <option value="{{ $dom->id }}">{{ $dom->domain }}</option>
                @endforeach
            </select>
        </div>
        <p class="text-xs text-muted mb-3">Password dibuat otomatis dan hanya ditampilkan sekali.</p>
        <button type="submit" class="btn btn-primary btn-sm">Buat database</button>
    </form>

    <div class="cc-card">
        <h3 style="margin: 0 0 8px;">Data koneksi</h3>
        <p class="text-xs text-muted mb-3">Isi ini di konfigurasi website, misalnya <code>wp-config.php</code> atau <code>.env</code>.</p>
        <div class="text-sm" style="display: grid; gap: 8px;">
            <div class="flex-between"><span>Host</span><strong class="font-mono">localhost</strong></div>
            <div class="flex-between"><span>Port</span><strong class="font-mono">3306</strong></div>
            <div class="flex-between"><span>Database</span><strong class="font-mono">{{ $databases->first()?->db_name ?? $user->username . '_db' }}</strong></div>
            <div class="flex-between"><span>User</span><strong class="font-mono">{{ $databases->first()?->db_user ?? $user->username . '_u' }}</strong></div>
        </div>
    </div>
</div>
@endsection
