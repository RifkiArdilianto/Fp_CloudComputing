@extends('layouts.public')

@section('title', 'cloudcuy — Hosting simpel, harga mahasiswa.')

@section('content')
@php
    $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));
@endphp

<section style="padding: 54px 0 42px;">
    <div class="container grid-2" style="align-items: center; gap: 36px;">
        <div>
            <x-status-badge color="yellow">Mulai Rp10.000/bulan • QRIS &amp; Transfer</x-status-badge>
            <h1 style="font-size: clamp(2.1rem, 4vw, 3.1rem); line-height: 1.1; font-weight: 800; margin: 16px 0 14px; letter-spacing: -0.03em;">
                Hosting simpel, harga mahasiswa.
            </h1>
            <p class="text-muted" style="font-size: 1.05rem; max-width: 480px;">
                Web hosting{{ $vpsEnabled ? ' dan VPS kecil' : '' }} buat tugas kuliah, portofolio, atau usaha yang baru jalan. Semuanya diatur dari satu panel.
            </p>
            <div class="flex-center mt-4" style="flex-wrap: wrap;">
                <a href="{{ route('packages.hosting') }}" class="btn btn-primary">Lihat paket</a>
                <a href="{{ route('login') }}" class="btn">Intip panelnya</a>
            </div>
        </div>

        <div class="cc-card" style="background: var(--cc-green); color: #fff;">
            <div class="flex-between mb-2">
                <span style="font-weight: 800;">Server cloudcuy</span>
                <x-status-badge color="green">Tiap kotak terisolasi</x-status-badge>
            </div>
            <div class="grid-3 mt-2" style="gap: 10px;">
                <div style="background: rgba(255,255,255,0.12); border: 1.5px solid #000; border-radius: 10px; padding: 10px; font-size: 0.78rem;">ct-01</div>
                <div style="background: rgba(255,255,255,0.12); border: 1.5px solid #000; border-radius: 10px; padding: 10px; font-size: 0.78rem;">ct-02</div>
                <div style="background: rgba(255,255,255,0.12); border: 1.5px solid #000; border-radius: 10px; padding: 10px; font-size: 0.78rem;">ct-03</div>
            </div>
            <div class="cc-card-flat mt-2" style="background: var(--cc-yellow); color: var(--cc-ink);">
                <div class="text-xs" style="font-weight: 800;">YANG INI PUNYAMU</div>
                <div class="font-mono" style="font-weight: 700;">namakamu.{{ $setting?->primary_domain ?? 'cloudcuy.my.id' }}</div>
                <div class="text-xs mt-1">RAM, disk, dan file terpisah aman per pengguna.</div>
            </div>
        </div>
    </div>
</section>

<section style="padding: 36px 0;">
    <div class="container">
        <div class="flex-between mb-3" style="flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0; font-size: 1.7rem; font-weight: 800;">Paket web hosting</h2>
                <p class="text-muted text-sm mt-1">Semua paket sudah termasuk SSL dan subdomain gratis.</p>
            </div>
            @if($vpsEnabled)
                <a href="{{ route('packages.vps') }}" class="btn btn-sm">Butuh server sendiri? Lihat VPS →</a>
            @endif
        </div>

        <div class="grid-3">
            @foreach($hostingPackages as $pkg)
                <div class="cc-card" style="{{ $pkg->is_popular ? 'background: #FEF9C3;' : '' }}">
                    <div class="flex-between">
                        <h3 style="margin: 0; font-size: 1.25rem; font-weight: 800;">{{ $pkg->name }}</h3>
                        @if($pkg->is_popular)
                            <x-status-badge color="yellow">Paling pas!</x-status-badge>
                        @endif
                    </div>
                    <p class="text-sm text-muted mt-1">{{ $pkg->tagline }}</p>
                    <div style="font-size: 1.8rem; font-weight: 800; margin: 14px 0;">
                        Rp{{ number_format($pkg->price_monthly, 0, ',', '.') }}
                        <span class="text-sm text-muted" style="font-weight: 500;">/ bulan</span>
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0 0 18px; display: grid; gap: 6px;" class="text-sm">
                        <li>✓ {{ $pkg->max_websites }} website</li>
                        <li>✓ Disk {{ round($pkg->disk_mb / 1024, 1) }} GB</li>
                        <li>✓ {{ $pkg->max_databases }} database MariaDB</li>
                        <li>✓ {{ $pkg->max_ftp_accounts }} akun FTP</li>
                    </ul>
                    <a href="{{ route('checkout.create', $pkg->slug) }}" class="btn {{ $pkg->is_popular ? 'btn-green' : 'btn-primary' }} btn-block">
                        Pilih {{ $pkg->name }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section style="padding: 36px 0; background: var(--cc-peach-soft); border-top: 2px solid var(--cc-border); border-bottom: 2px solid var(--cc-border);">
    <div class="container grid-2" style="align-items: center; gap: 28px;">
        <div>
            <h2 style="margin: 0; font-size: 1.7rem; font-weight: 800;">Satu panel, nggak perlu hafal perintah Linux</h2>
            <div class="mt-3" style="display: grid; gap: 12px;">
                <div><strong>Upload file dari browser</strong> — atau sambungkan FileZilla lewat akun FTP.</div>
                <div><strong>Bikin database sekali klik</strong> — nama, user, dan password langsung jadi.</div>
                <div><strong>Pakai domain sendiri</strong> — belum punya? Pakai subdomain gratis dulu.</div>
                <div><strong>Tagihan jelas</strong> — jatuh tempo dan riwayat bayar ada di satu halaman.</div>
            </div>
        </div>
        <div class="cc-card">
            <div class="flex-between mb-2">
                <strong>Cuy Pas</strong>
                <x-status-badge color="green">Aktif</x-status-badge>
            </div>
            <div class="text-sm text-muted mb-2">kopisenja.my.id</div>
            <x-progress-quota label="Disk" :used="1.2" :total="3" unit="GB" class="mb-2" />
            <x-progress-quota label="Website" :used="2" :total="3" class="mb-2" />
            <x-progress-quota label="Database" :used="2" :total="3" />
        </div>
    </div>
</section>

<section style="padding: 40px 0;">
    <div class="container">
        <h2 style="margin: 0 0 18px; font-size: 1.6rem; font-weight: 800;">Dari pesan sampai online</h2>
        <div class="grid-3">
            <div class="cc-card-flat">
                <x-status-badge color="blue">Langkah 1</x-status-badge>
                <h3 class="mt-2 mb-2" style="font-size: 1.05rem;">Pilih paket</h3>
                <p class="text-sm text-muted" style="margin: 0;">Tentukan paket dan lama langganan, lalu isi alamat website.</p>
            </div>
            <div class="cc-card-flat">
                <x-status-badge color="yellow">Langkah 2</x-status-badge>
                <h3 class="mt-2 mb-2" style="font-size: 1.05rem;">Bayar dan kirim bukti</h3>
                <p class="text-sm text-muted" style="margin: 0;">Scan QRIS atau transfer, lalu upload buktinya.</p>
            </div>
            <div class="cc-card-flat">
                <x-status-badge color="green">Langkah 3</x-status-badge>
                <h3 class="mt-2 mb-2" style="font-size: 1.05rem;">Masuk ke panel</h3>
                <p class="text-sm text-muted" style="margin: 0;">Begitu pembayaran dicek admin, layanan aktif dan siap diisi.</p>
            </div>
        </div>
    </div>
</section>
@endsection
