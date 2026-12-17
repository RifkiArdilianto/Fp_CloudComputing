@extends('layouts.app')

@section('title', 'File dan FTP — cloudcuy User')
@section('page_title', 'File dan FTP')

@section('content')
@php
    $diskUsedGb = round(($service?->disk_used_mb ?? 0) / 1024, 1);
    $diskTotalGb = round(($service?->package?->disk_mb ?? 1024) / 1024, 1);
    $maxFtp = $service?->package?->max_ftp_accounts ?? 1;
@endphp

<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">File dan FTP</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Disk terpakai {{ $diskUsedGb }} dari {{ $diskTotalGb }} GB.</p>
    </div>
    <div class="flex-center">
        <button type="button" class="btn btn-sm" data-modal-open="modal-new-folder">Folder baru</button>
        <button type="button" class="btn btn-primary btn-sm" data-modal-open="modal-upload-file">Upload file</button>
    </div>
</div>

@if($editingFile)
    <div class="cc-card mb-3" style="background: #FEF9C3;">
        <div class="flex-between mb-2">
            <strong>Edit File: <code class="font-mono">{{ $editingFile['path'] }}</code></strong>
            <a href="{{ route('client.files.index', ['path' => $path]) }}" class="btn btn-sm">Tutup Editor</a>
        </div>
        <form action="{{ route('client.files.save') }}" method="POST">
            @csrf
            <input type="hidden" name="file_path" value="{{ $editingFile['path'] }}">
            <textarea name="content" rows="12" class="form-control font-mono text-xs" style="background: #0F172A; color: #E2E8F0;">{{ $editingFile['content'] }}</textarea>
            <button type="submit" class="btn btn-green btn-sm mt-2">Simpan Perubahan</button>
        </form>
    </div>
@endif

<div class="cc-card mb-3">
    <div class="flex-between mb-2">
        <div class="text-sm">
            Direktori saat ini: <strong class="font-mono">{{ $path }}</strong>
        </div>
        @if($path !== '/')
            <a href="{{ route('client.files.index', ['path' => dirname($path) === '\\' ? '/' : dirname($path)]) }}" class="btn btn-sm">← Naik 1 folder</a>
        @endif
    </div>

    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Ukuran</th>
                    <th>Diubah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    @php
                        $itemPath = rtrim($path, '/') . '/' . $item['name'];
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $item['type'] === 'dir' ? '📁' : '📄' }} {{ $item['name'] }}</strong>
                        </td>
                        <td class="text-sm text-muted">{{ $item['size'] ?? '-' }}</td>
                        <td class="text-sm text-muted">{{ $item['modified_at'] ?? '-' }}</td>
                        <td>
                            <div class="flex-center">
                                @if($item['type'] === 'dir')
                                    <a href="{{ route('client.files.index', ['path' => $itemPath]) }}" class="btn btn-sm">Buka</a>
                                @else
                                    <a href="{{ route('client.files.index', ['path' => $path, 'edit' => $itemPath]) }}" class="btn btn-sm">Edit</a>
                                @endif
                                <button type="button" class="btn btn-sm" data-modal-open="modal-rename-{{ md5($itemPath) }}">Rename</button>
                                <form action="{{ route('client.files.delete') }}" method="POST" onsubmit="return confirm('Hapus {{ $item['name'] }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="target_path" value="{{ $itemPath }}">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>

                            <x-modal id="modal-rename-{{ md5($itemPath) }}" title="Rename {{ $item['name'] }}">
                                <form action="{{ route('client.files.rename') }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="old_path" value="{{ $itemPath }}">
                                    <div class="form-group">
                                        <label class="form-label">Nama baru</label>
                                        <input type="text" name="new_name" value="{{ $item['name'] }}" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block">Simpan Nama</button>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Folder ini kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card">
    <div class="flex-between mb-2" style="flex-wrap: wrap;">
        <div>
            <h3 style="margin: 0;">Akun FTP</h3>
            <div class="text-xs text-muted">
                Server: <strong class="font-mono">ftp.{{ $setting?->primary_domain ?? 'cloudcuy.my.id' }}</strong>, port <strong>21</strong> • {{ $ftpAccounts->count() }} dari {{ $maxFtp }} akun terpakai.
            </div>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-modal-open="modal-add-ftp">+ Buat akun FTP</button>
    </div>

    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Folder</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($ftpAccounts as $ftp)
                    <tr>
                        <td class="font-mono"><strong>{{ $ftp->ftp_username }}</strong></td>
                        <td class="font-mono text-xs">{{ $ftp->home_directory }}</td>
                        <td><x-status-badge color="green">Aktif</x-status-badge></td>
                        <td><button type="button" class="btn btn-sm" data-modal-open="modal-ftp-pass-{{ $ftp->id }}">Ganti password</button></td>
                    </tr>

                    <x-modal id="modal-ftp-pass-{{ $ftp->id }}" title="Ganti Password {{ $ftp->ftp_username }}">
                        <form action="{{ route('client.files.ftp.password', $ftp) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="form-group">
                                <label class="form-label">Password baru</label>
                                <input type="password" name="password" class="form-control" minlength="8" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Simpan Password</button>
                        </form>
                    </x-modal>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada akun FTP.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-modal id="modal-new-folder" title="Buat Folder Baru">
    <form action="{{ route('client.files.mkdir') }}" method="POST">
        @csrf
        <input type="hidden" name="current_path" value="{{ $path }}">
        <div class="form-group">
            <label class="form-label">Nama folder</label>
            <input type="text" name="folder_name" class="form-control" placeholder="contoh: assets" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Buat Folder</button>
    </form>
</x-modal>

<x-modal id="modal-upload-file" title="Upload File ke {{ $path }}">
    <form action="{{ route('client.files.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="current_path" value="{{ $path }}">
        <div class="form-group">
            <label class="form-label">Pilih file (maks 10 MB)</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Upload Sekarang</button>
    </form>
</x-modal>

<x-modal id="modal-add-ftp" title="Buat Akun FTP Baru">
    <form action="{{ route('client.files.ftp.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Username (awalan otomatis {{ $user->username }}_)</label>
            <input type="text" name="ftp_suffix" class="form-control" placeholder="contoh: toko" required>
        </div>
        <div class="form-group">
            <label class="form-label">Folder akses</label>
            <input type="text" name="home_directory" class="form-control" value="/" required>
        </div>
        <div class="form-group">
            <label class="form-label">Password FTP</label>
            <input type="password" name="password" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Buat Akun FTP</button>
    </form>
</x-modal>
@endsection
