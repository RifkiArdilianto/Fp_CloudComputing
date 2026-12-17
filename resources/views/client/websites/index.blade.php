@extends('layouts.app')

@section('title', 'Website — cloudcuy User')
@section('page_title', 'Website')

@section('content')
@php
    $maxWeb = $service?->package?->max_websites ?? 1;
@endphp

<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Website</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">{{ $domains->count() }} dari {{ $maxWeb }} website terpakai di paket {{ $service?->label ?? '-' }}.</p>
    </div>
    <a href="{{ route('client.websites.create') }}" class="btn btn-primary btn-sm">+ Tambah website</a>
</div>

<div class="cc-card mb-3">
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Alamat</th>
                    <th>Folder</th>
                    <th>PHP</th>
                    <th>SSL</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($domains as $dom)
                    <tr>
                        <td><strong>{{ $dom->domain }}</strong></td>
                        <td class="font-mono text-xs">{{ $dom->document_root }}</td>
                        <td>{{ $dom->php_version }}</td>
                        <td><x-status-badge :color="$dom->ssl_status === 'active' ? 'green' : 'yellow'">{{ $dom->ssl_status === 'active' ? 'Aktif' : 'Pending' }}</x-status-badge></td>
                        <td><a href="{{ route('client.websites.show', $dom) }}" class="btn btn-sm">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada website terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card">
    <h3 style="margin: 0 0 6px;">Sambungkan domain sendiri</h3>
    <p class="text-sm text-muted mb-3">Buka pengaturan domain di tempat kamu beli, lalu ganti nameserver-nya jadi dua ini. Setelah tersambung, SSL dipasang otomatis.</p>
    <div class="grid-2" style="gap: 12px;">
        <div class="cc-card-flat flex-between" style="padding: 10px 14px;">
            <div>
                <div class="text-xs text-muted">Nameserver 1</div>
                <strong class="font-mono text-sm">{{ $setting?->nameserver_1 ?? 'ns1.cloudcuy.my.id' }}</strong>
            </div>
            <button type="button" class="btn btn-sm" data-copy="{{ $setting?->nameserver_1 ?? 'ns1.cloudcuy.my.id' }}">Salin</button>
        </div>
        <div class="cc-card-flat flex-between" style="padding: 10px 14px;">
            <div>
                <div class="text-xs text-muted">Nameserver 2</div>
                <strong class="font-mono text-sm">{{ $setting?->nameserver_2 ?? 'ns2.cloudcuy.my.id' }}</strong>
            </div>
            <button type="button" class="btn btn-sm" data-copy="{{ $setting?->nameserver_2 ?? 'ns2.cloudcuy.my.id' }}">Salin</button>
        </div>
    </div>
</div>
@endsection
