@extends('layouts.app')

@section('title', 'Tambah Website — cloudcuy User')
@section('page_title', 'Tambah website')

@section('content')
@php
    $maxWeb = $service?->package?->max_websites ?? 1;
    $primaryDomain = $setting?->primary_domain ?? 'cloudcuy.my.id';
@endphp

<div class="mb-3">
    <a href="{{ route('client.websites.index') }}" class="text-sm text-muted">← Kembali ke Website</a>
    <h1 style="margin: 4px 0 0; font-size: 1.6rem; font-weight: 800;">Tambah website</h1>
    <p class="text-sm text-muted" style="margin: 2px 0 0;">Sisa {{ max(0, $maxWeb - $usedWebsites) }} slot website di paket {{ $service?->label ?? '-' }}.</p>
</div>

<div class="grid-2" style="grid-template-columns: 1.45fr 1fr; align-items: start;">
    <form action="{{ route('client.websites.store') }}" method="POST" class="cc-card">
        @csrf
        <div class="flex-center mb-3">
            <label style="cursor: pointer;">
                <input type="radio" name="domain_mode" value="subdomain" {{ old('domain_mode', 'subdomain') === 'subdomain' ? 'checked' : '' }}>
                <strong>Subdomain gratis</strong>
            </label>
            <label style="cursor: pointer;">
                <input type="radio" name="domain_mode" value="custom_domain" {{ old('domain_mode') === 'custom_domain' ? 'checked' : '' }}>
                <strong>Domain sendiri</strong>
            </label>
        </div>

        <div class="form-group">
            <label class="form-label">Nama subdomain / domain</label>
            <input type="text" name="domain_input" value="{{ old('domain_input') }}" class="form-control" placeholder="contoh: namakamu (jadi namakamu.{{ $primaryDomain }})" required>
            @error('domain_input') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Folder (Document Root)</label>
                <input type="text" name="document_root" value="{{ old('document_root') }}" class="form-control" placeholder="/namafolder">
            </div>
            <div class="form-group">
                <label class="form-label">Versi PHP</label>
                <select name="php_version" class="form-control">
                    <option value="8.3">PHP 8.3 (Disarankan)</option>
                    <option value="8.2">PHP 8.2</option>
                    <option value="8.1">PHP 8.1</option>
                </select>
            </div>
        </div>

        <label class="flex-center text-sm mb-3" style="gap: 8px; cursor: pointer;">
            <input type="checkbox" name="install_wordpress" value="1">
            <span>Sekalian pasang WordPress</span>
        </label>

        <div class="flex-center">
            <button type="submit" class="btn btn-primary">Buat website</button>
            <a href="{{ route('client.websites.index') }}" class="btn">Batal</a>
        </div>
    </form>

    <div class="cc-card">
        <h3 style="margin: 0 0 12px;">Jatah paket</h3>
        <x-progress-quota label="Website" :used="$usedWebsites" :total="$maxWeb" class="mb-2" />
        <x-progress-quota label="Disk" :used="round(($service?->disk_used_mb ?? 0) / 1024, 1)" :total="round(($service?->package?->disk_mb ?? 1024) / 1024, 1)" unit="GB" class="mb-3" />
        <p class="text-xs text-muted" style="margin-bottom: 0;">Butuh lebih banyak slot website? Hubungi admin untuk upgrade paket.</p>
    </div>
</div>
@endsection
