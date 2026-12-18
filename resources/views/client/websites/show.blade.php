@extends('layouts.app')

@section('title', $domain->domain . ' — cloudcuy User')
@section('page_title', $domain->domain)

@section('content')
<div class="heading">
    <div>
        <h1>{{ $domain->domain }}</h1>
        <p class="text-sm text-muted">Website di paket {{ $domain->service?->label }}, online sejak {{ $domain->created_at?->locale('id')->translatedFormat('j F Y') }}</p>
    </div>
    <div class="flex-center">
        <a href="{{ route('client.files.index') }}" class="btn">Buka file</a>
        <a href="https://{{ $domain->domain }}" target="_blank" class="btn btn-primary">Lihat website</a>
    </div>
</div>

<a class="back" href="{{ route('client.websites.index') }}">Kembali ke Website</a>
<div class="split detail">
    <form action="{{ route('client.websites.update', $domain) }}" method="POST" class="cc-card">
        @csrf
        @method('PUT')
        <h3 class="mb-2">Pengaturan</h3>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Versi PHP</label>
                <select name="php_version" class="form-control">
                    @foreach(['8.3', '8.2', '8.1'] as $ver)
                        <option value="{{ $ver }}" {{ $domain->php_version === $ver ? 'selected' : '' }}>PHP {{ $ver }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Folder</label>
                <input type="text" name="document_root" value="{{ $domain->document_root }}" class="form-control" required>
            </div>
        </div>
        <label class="flex-center mt-4 mb-3" style="gap: 8px; cursor: pointer;">
            <input type="checkbox" name="force_https" value="1" {{ $domain->force_https ? 'checked' : '' }}>
            <span>Selalu pakai HTTPS</span>
        </label>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>

    <div class="cc-card">
        <div class="flex-between mb-2">
            <h3>Info</h3>
            <x-status-badge :color="$domain->status === 'active' ? 'green' : 'red'">{{ $domain->status === 'active' ? 'Online' : ucfirst($domain->status) }}</x-status-badge>
        </div>
        <div>
            <div class="row">
                <span>SSL</span>
                <div class="flex-center">
                    <x-status-badge :color="$domain->ssl_status === 'active' ? 'green' : 'yellow'">{{ $domain->ssl_status === 'active' ? 'Aktif' : 'Pending' }}</x-status-badge>
                    <form action="{{ route('client.websites.ssl', $domain) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn">Perbarui SSL</button>
                    </form>
                </div>
            </div>
            <div class="row">Disk<strong>{{ $domain->disk_used_mb }} MB</strong></div>
            <div class="row">Database<strong>{{ $database?->db_name ?? '-' }}</strong></div>
            <div class="row">Akun FTP<strong>{{ $ftpAccount?->ftp_username ?? '-' }}</strong></div>
        </div>
    </div>
</div>

<h3 class="mt-4 mb-2">Error terakhir</h3>
<div class="cc-table-wrap">
    <table class="cc-table">
        <thead><tr><th>Waktu</th><th>Pesan</th></tr></thead>
        <tbody>
            @forelse($domainErrors as $error)
                <tr><td>{{ $error->created_at->locale('id')->translatedFormat('j M Y, H.i') }}</td><td>{{ $error->message }}</td></tr>
            @empty
                <tr><td colspan="2">Belum ada error yang tercatat untuk domain ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="cc-card mt-4 flex-between">
    <div>
        <strong>Hapus website</strong>
        <div class="text-sm text-muted">File dan pengaturannya ikut dihapus. Database tetap ada.</div>
    </div>
    <form action="{{ route('client.websites.destroy', $domain) }}" method="POST" onsubmit="return confirm('Yakin hapus website {{ $domain->domain }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus website</button>
    </form>
</div>
@endsection
