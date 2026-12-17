@extends('layouts.public')

@section('title', 'Selesaikan pesanan — cloudcuy')

@section('content')
@php
    $isVps = $package->type === 'vps';
    $primaryDomain = $setting?->primary_domain ?? 'cloudcuy.my.id';
@endphp

<section style="padding: 36px 0;">
    <div class="container">
        <div class="flex-center text-sm mb-3">
            <x-status-badge color="yellow">1 Pesanan</x-status-badge>
            <span class="text-muted">→ 2 Pembayaran → 3 Aktif</span>
        </div>

        <h1 style="margin: 0 0 20px; font-size: 1.9rem; font-weight: 800;">Selesaikan pesanan</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid-2" style="grid-template-columns: 1.45fr 1fr; align-items: start;">
            @csrf
            <input type="hidden" name="hosting_package_id" value="{{ $package->id }}">

            <div style="display: grid; gap: 18px;">
                <div class="cc-card">
                    <h3 style="margin: 0 0 10px;">Lama langganan</h3>
                    <div class="grid-2" style="gap: 10px;">
                        @foreach([1, 3, 6, 12] as $months)
                            <label class="cc-card-flat" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center; padding: 12px;">
                                <span>
                                    <input type="radio" name="duration_months" value="{{ $months }}" data-months="{{ $months }}"
                                           {{ old('duration_months', 1) == $months ? 'checked' : '' }}>
                                    <strong>{{ $months }} bulan</strong>
                                </span>
                                <span class="text-sm">Rp{{ number_format($package->price_monthly * $months, 0, ',', '.') }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="cc-card">
                    @if($isVps)
                        <h3 style="margin: 0 0 12px;">Konfigurasi VPS LXD</h3>
                        <div class="form-group">
                            <label class="form-label" for="vps_os">Sistem operasi</label>
                            <select id="vps_os" name="vps_os" class="form-control">
                                <option value="ubuntu-24.04" {{ old('vps_os') === 'ubuntu-24.04' ? 'selected' : '' }}>Ubuntu 24.04 LTS</option>
                                <option value="debian-12" {{ old('vps_os') === 'debian-12' ? 'selected' : '' }}>Debian 12</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="vps_hostname">Hostname container</label>
                            <input id="vps_hostname" type="text" name="vps_hostname" value="{{ old('vps_hostname', 'myvps') }}" class="form-control" required>
                            @error('vps_hostname') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    @else
                        <h3 style="margin: 0 0 12px;">Alamat website</h3>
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
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="target_domain">Nama subdomain / domain</label>
                            <input id="target_domain" type="text" name="target_domain" value="{{ old('target_domain') }}" class="form-control"
                                   placeholder="contoh: namakamu (jadi namakamu.{{ $primaryDomain }})" required>
                            <div class="form-hint">Untuk subdomain gratis cukup isi namanya (mis. <code>kopisenja</code>). Untuk domain sendiri isi lengkap (mis. <code>kopisenja.my.id</code>).</div>
                            @error('target_domain') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    @endif
                </div>

                @guest
                    <div class="cc-card">
                        <div class="flex-between mb-2">
                            <h3 style="margin: 0;">Data kamu</h3>
                            <a href="{{ route('login') }}" class="text-sm" style="font-weight: 700; text-decoration: underline;">Sudah punya akun? Masuk</a>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Nama lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama kamu" required>
                                @error('name') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xx xxxx xxxx" required>
                                @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                                @error('email') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Buat password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                                @error('password') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                @endguest
            </div>

            <div class="cc-card">
                <div class="flex-between mb-2">
                    <h3 style="margin: 0;">{{ $package->name }}</h3>
                    <x-status-badge color="green">{{ strtoupper($package->type) }}</x-status-badge>
                </div>
                <ul style="list-style: none; padding: 0; margin: 0 0 14px; display: grid; gap: 6px;" class="text-sm text-muted">
                    @if($isVps)
                        <li>RAM: {{ $package->ram_mb }} MB</li>
                        <li>Disk: {{ round($package->disk_mb / 1024) }} GB</li>
                        <li>CPU: {{ $package->cpu_cores }} core bersama</li>
                    @else
                        <li>Website: {{ $package->max_websites }}</li>
                        <li>Disk: {{ round($package->disk_mb / 1024, 1) }} GB</li>
                        <li>Database: {{ $package->max_databases }}</li>
                        <li>Akun FTP: {{ $package->max_ftp_accounts }}</li>
                    @endif
                </ul>
                <div style="border-top: 2px solid var(--cc-border); padding-top: 12px;" class="flex-between">
                    <strong>Total</strong>
                    <strong id="checkout-total" style="font-size: 1.35rem;">Rp{{ number_format($package->price_monthly, 0, ',', '.') }}</strong>
                </div>
                <button type="submit" class="btn btn-primary btn-block mt-3">Lanjut bayar</button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const basePrice = {{ $package->price_monthly }};
    document.querySelectorAll('input[name="duration_months"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            const months = parseInt(radio.dataset.months || '1', 10);
            const total = basePrice * months;
            document.getElementById('checkout-total').textContent = 'Rp' + total.toLocaleString('id-ID');
        });
    });
</script>
@endpush
