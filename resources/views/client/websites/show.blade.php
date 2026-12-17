@extends('layouts.app')

@section('title', $domain->domain . ' — cloudcuy User')
@section('page_title', $domain->domain)

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <a href="{{ route('client.websites.index') }}" class="text-sm text-muted">← Kembali ke Website</a>
        <h1 style="margin: 4px 0 0; font-size: 1.6rem; font-weight: 800;">{{ $domain->domain }}</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Online sejak {{ $domain->created_at?->format('d F Y') }}</p>
    </div>
    <div class="flex-center">
        <a href="{{ route('client.files.index') }}" class="btn btn-sm">Buka file</a>
        <a href="https://{{ $domain->domain }}" target="_blank" class="btn btn-primary btn-sm">Lihat website</a>
    </div>
</div>

<div class="grid-2" style="align-items: start;">
    <form action="{{ route('client.websites.update', $domain) }}" method="POST" class="cc-card">
        @csrf
        @method('PUT')
        <h3 style="margin: 0 0 12px;">Pengaturan</h3>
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
                <label class="form-label">Folder (Document Root)</label>
                <input type="text" name="document_root" value="{{ $domain->document_root }}" class="form-control" required>
            </div>
        </div>
        <label class="flex-center text-sm mb-3" style="gap: 8px; cursor: pointer;">
            <input type="checkbox" name="force_https" value="1" {{ $domain->force_https ? 'checked' : '' }}>
            <span>Selalu pakai HTTPS</span>
        </label>
        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
    </form>

    <div class="cc-card">
        <div class="flex-between mb-2">
            <h3 style="margin: 0;">Info</h3>
            <x-status-badge :color="$domain->status === 'active' ? 'green' : 'red'">{{ $domain->status === 'active' ? 'Online' : ucfirst($domain->status) }}</x-status-badge>
        </div>
        <div class="text-sm" style="display: grid; gap: 6px;">
            <div class="flex-between">
                <span>SSL:</span>
                <span class="flex-center">
                    <x-status-badge :color="$domain->ssl_status === 'active' ? 'green' : 'yellow'">{{ $domain->ssl_status === 'active' ? 'Aktif' : 'Pending' }}</x-status-badge>
                    <form action="{{ route('client.websites.ssl', $domain) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm">Perbarui SSL</button>
                    </form>
                </span>
            </div>
            <div>Disk: <strong>{{ $domain->disk_used_mb }} MB</strong></div>
            <div>Database: <strong class="font-mono">{{ $database?->db_name ?? '-' }}</strong></div>
            <div>Akun FTP: <strong class="font-mono">{{ $ftpAccount?->ftp_username ?? '-' }}</strong></div>
        </div>
    </div>
</div>

<div class="cc-card mt-3 flex-between" style="background: var(--cc-danger-soft); flex-wrap: wrap;">
    <div>
        <strong>Hapus website</strong>
        <div class="text-xs text-muted">File dan pengaturannya ikut dihapus. Database tetap ada.</div>
    </div>
    <form action="{{ route('client.websites.destroy', $domain) }}" method="POST" onsubmit="return confirm('Yakin hapus website {{ $domain->domain }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Hapus website</button>
    </form>
</div>
@endsection
