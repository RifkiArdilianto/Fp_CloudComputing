@extends('layouts.app')

@section('title', 'Website — cloudcuy User')
@section('page_title', 'Website')

@section('content')
@php
    $maxWeb = $service?->package?->max_websites ?? 1;
@endphp

<div class="heading" style="flex-wrap: wrap;">
    <div>
        <h1>Website</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">{{ $domains->count() }} dari {{ $maxWeb }} website terpakai di paket {{ $service?->label ?? '-' }}.</p>
    </div>
    <a href="{{ route('client.websites.create') }}" class="btn btn-primary"><x-icon name="plus" /> Tambah website</a>
</div>

<div class="mb-3">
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
                        <td>{{ str_replace('/home/'.auth()->user()->username.'/', '/', $dom->document_root) }}</td>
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
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead><tr><th>Urutan</th><th>Nameserver</th><th></th></tr></thead>
            <tbody>
                @foreach([$setting?->nameserver_1 ?? 'ns1.cloudcuy.my.id', $setting?->nameserver_2 ?? 'ns2.cloudcuy.my.id'] as $ns)
                    <tr><td>Nameserver {{ $loop->iteration }}</td><td>{{ $ns }}</td>
                        <td><button class="btn btn-sm" data-copy="{{ $ns }}">Salin</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <form action="{{ route('client.websites.create') }}" class="filters mt-3">
        <input type="hidden" name="domain_mode" value="custom_domain">
        <label style="flex:1; min-width:180px"><span class="form-label">Domain yang mau disambungkan</span>
            <input class="form-control" name="domain_input" placeholder="contoh.my.id" required>
        </label>
        <button class="btn btn-green" style="align-self:end">Cek dan sambungkan</button>
    </form>
</div>
@endsection
