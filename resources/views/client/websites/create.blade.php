@extends('layouts.app')

@section('title', 'Tambah Website — cloudcuy User')
@section('page_title', 'Tambah website')

@section('content')
@php
    $maxWeb = $service?->package?->max_websites ?? 1;
    $primaryDomain = $setting?->primary_domain ?? 'cloudcuy.my.id';
@endphp

<div class="heading"><div>
    <h1>Tambah website</h1>
    <p class="text-sm text-muted">Sisa {{ max(0, $maxWeb - $usedWebsites) }} slot website di paket {{ $service?->label ?? '-' }}.</p></div>
</div>

<a class="back" href="{{ route('client.websites.index') }}">Kembali ke Website</a>
<div class="split">
    <form action="{{ route('client.websites.store') }}" method="POST" class="cc-card">
        @csrf
        <h3 class="mb-2">Data website</h3>
        <span class="form-label">Alamat</span>
        <div class="flex-center mb-3">
            <label class="flex-center">
                <input type="radio" name="domain_mode" value="subdomain" {{ old('domain_mode', request('domain_mode','subdomain')) === 'subdomain' ? 'checked' : '' }}>
                <strong>Subdomain gratis</strong>
            </label>
            <label class="flex-center">
                <input type="radio" name="domain_mode" value="custom_domain" {{ old('domain_mode', request('domain_mode')) === 'custom_domain' ? 'checked' : '' }}>
                <strong>Domain sendiri</strong>
            </label>
        </div>

        <div class="form-group">
            <label class="form-label">Nama subdomain / domain</label>
            <input type="text" name="domain_input" value="{{ old('domain_input', request('domain_input')) }}" class="form-control" placeholder="namakamu" required>
            <p class="form-hint domain-preview" data-suffix=".{{ $primaryDomain }}">Jadinya namakamu.{{ $primaryDomain }}</p>
            @error('domain_input') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Folder</label>
                <input type="text" name="document_root" value="{{ old('document_root') }}" class="form-control" placeholder="/namafolder">
            </div>
            <div class="form-group">
                <label class="form-label">Versi PHP</label>
                <select name="php_version" class="form-control">
                    <option value="8.3">8.3</option>
                    <option value="8.2">PHP 8.2</option>
                    <option value="8.1">PHP 8.1</option>
                </select>
            </div>
        </div>

        <label class="flex-center mt-4 mb-3" style="gap: 8px; cursor: pointer;">
            <input type="checkbox" name="install_wordpress" value="1">
            <span>Sekalian pasang WordPress</span>
        </label>

        <div class="flex-center">
            <button type="submit" class="btn btn-primary">Buat website</button>
            <a href="{{ route('client.websites.index') }}" class="btn">Batal</a>
        </div>
    </form>

    <div class="cc-card">
        <h3 class="mb-2">Jatah paket</h3>
        <x-progress-quota label="Website" :used="$usedWebsites" :total="$maxWeb" class="mb-2" />
        <x-progress-quota label="Disk" highlight :used="round(($service?->disk_used_mb ?? 0) / 1024, 1)" :total="round(($service?->package?->disk_mb ?? 1024) / 1024, 1)" unit="GB" class="mb-3" />
        <p class="text-sm text-muted" style="margin-bottom: 0;">Butuh lebih banyak slot website? Hubungi admin untuk upgrade paket.</p>
        <a href="{{ route('packages.hosting') }}" class="btn mt-3">Lihat paket</a>
    </div>
</div>
@endsection
