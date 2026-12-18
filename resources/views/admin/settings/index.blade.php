@extends('layouts.app')

@section('title', 'Pengaturan & Koneksi Server — cloudcuy Admin')
@section('page_title', 'Pengaturan')

@section('content')
<div class="heading">
    <div><h1>Pengaturan</h1><p>Pembayaran, kontak, aturan layanan, dan koneksi server.</p></div>
    <button form="settings" class="btn btn-primary">Simpan semua</button>
</div>
@if(session('ping_result'))
    @php $ping = session('ping_result'); @endphp
    <div class="cc-card mb-3" style="background: {{ $ping['success'] ? 'var(--cc-green-soft)' : 'var(--cc-danger-soft)' }};">
        <div class="flex-between">
            <strong>Hasil Test Connection: {{ $ping['message'] }}</strong>
            <x-status-badge :color="$ping['success'] ? 'green' : 'red'">HTTP {{ $ping['status_code'] }}</x-status-badge>
        </div>
        @if(!empty($ping['data']))
            <pre class="console-box mt-2" style="margin-bottom: 0;">{{ json_encode($ping['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        @endif
    </div>
@endif

<form id="settings" class="stack" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="split detail">
        <section class="cc-card">
            <h3 class="mb-2">Pembayaran</h3>
            <div class="billing-settings">
                <label class="qr-upload">
                    <input class="sr-only" type="file" name="qris_image" accept="image/*" onchange="if(this.files[0]) this.nextElementSibling.textContent=this.files[0].name">
                    <span>
                        @if($setting->qris_image_path)
                            <img src="{{ asset('storage/'.$setting->qris_image_path) }}" alt="Ganti gambar QRIS">
                        @else
                            Gambar QRIS
                        @endif
                    </span>
                </label>
                <div>
                    <x-field label="Nama bank" name="bank_name" :value="$setting->bank_name" />
                    <x-field label="Nomor rekening" name="bank_account_number" :value="$setting->bank_account_number" />
                    <x-field label="Atas nama" name="bank_account_holder" :value="$setting->bank_account_holder" />
                </div>
            </div>
        </section>
        <section class="cc-card">
            <h3 class="mb-2">Kontak</h3>
            <x-field label="Email bantuan" type="email" name="support_email" :value="$setting->support_email ?? 'admin@cloudcuy.my.id'" required />
            <x-field label="WhatsApp admin" name="support_whatsapp" :value="$setting->support_whatsapp" />
            <x-field label="Domain utama" name="primary_domain" :value="$setting->primary_domain ?? 'cloudcuy.my.id'" required />
        </section>
    </div>
    <section class="cc-card stack">
        <h3>Aturan layanan</h3>
        <div class="grid-2">
            <x-field label="Tagihan dikirim sebelum jatuh tempo (hari)" type="number" name="invoice_reminder_days" :value="$setting->invoice_reminder_days ?? 7" min="1" max="30" required />
            <x-field label="Ditangguhkan setelah telat (hari)" type="number" name="suspend_grace_days" :value="$setting->suspend_grace_days ?? 3" min="1" max="30" required />
        </div>
        <label class="flex-center"><input type="checkbox" name="send_email_reminders" value="1" @checked($setting->send_email_reminders)>Kirim pengingat lewat email</label>
    </section>
    @php
        $driver = $setting->driver ?: config('services.panel.driver', 'mock');
    @endphp
    <details @if($errors->any() || !$setting->exists || session('ping_result') || ($driver === 'api' && $setting->last_ping_status !== 'online')) open @endif class="cc-card">
        <summary>Koneksi server dan DNS · {{ $driver === 'api' ? 'Live Server' : 'Mock Mode' }}</summary>
        <div class="mt-3" id="koneksi-server">
            <div class="form-group">
                <label class="form-label" for="server-driver">Mode server</label>
                <select id="server-driver" name="driver" class="form-control">
                    <option value="mock" @selected(old('driver', $driver) === 'mock')>Mock Mode (simulasi lokal)</option>
                    <option value="api" @selected(old('driver', $driver) === 'api')>Live Server (server fisik)</option>
                </select>
                <div class="form-hint">Simpan perubahan sebelum mengetes koneksi. Di Live Server, perintah dikirim ke server fisik.</div>
            </div>
            <div class="form-group">
                <label class="form-label">Server API URL</label>
                <input type="url" name="api_url" value="{{ old('api_url', $setting->api_url) }}" class="form-control" placeholder="https://agent.domainkamu.com/api">
                <div class="form-hint">Gunakan HTTPS (mis. via Cloudflare Tunnel) saat terhubung ke laptop berbeda.</div>
            </div>
            <div class="form-group">
                <label class="form-label">API Key / Bearer Token (disimpan terenkripsi)</label>
                <input type="password" name="api_token" class="form-control" placeholder="{{ $setting->api_token_encrypted ? '•••••••• (kosongkan jika tidak ingin ubah)' : 'Masukkan API Key Server Agent' }}">
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nama Node LXD</label>
                    <input type="text" name="node_name" value="{{ old('node_name', $setting->node_name ?? 'hosting-server') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">IP Internal Node</label>
                    <input type="text" name="node_ip" value="{{ old('node_ip', $setting->node_ip ?? '10.153.204.112') }}" class="form-control" required>
                </div>
            </div>
            <div class="mt-2" style="display: grid; gap: 8px;">
                <label class="flex-center text-sm" style="gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="feature_vps_enabled" value="1" {{ $setting->feature_vps_enabled ? 'checked' : '' }}>
                    <span>Aktifkan Fitur VPS LXD (tampilkan menu &amp; katalog VPS)</span>
                </label>
                <label class="flex-center text-sm" style="gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="feature_powerdns_enabled" value="1" {{ $setting->feature_powerdns_enabled ? 'checked' : '' }}>
                    <span>Aktifkan PowerDNS di Service Stack</span>
                </label>
            </div>

            <div class="grid-2 mt-3">
                <x-field label="Nameserver 1" name="nameserver_1" :value="$setting->nameserver_1 ?? 'ns1.cloudcuy.my.id'" required />
                <x-field label="Nameserver 2" name="nameserver_2" :value="$setting->nameserver_2 ?? 'ns2.cloudcuy.my.id'" required />
            </div>
            <div class="flex-center mt-3">
                <button type="submit" class="btn btn-primary">Simpan semua</button>
                <button form="ping" class="btn">Tes koneksi tersimpan</button>
                @if($driver === 'api' && $setting->last_ping_at && in_array($setting->last_ping_status, ['online', 'unreachable'], true))
                    <small>{{ $setting->last_ping_status === 'online' ? 'Terhubung' : 'Gagal terhubung' }} · {{ $setting->last_ping_at->format('d/m/Y H:i') }}</small>
                @endif
            </div>
        </div>
    </details>
</form>
<form id="ping" method="POST" action="{{ route('admin.settings.test-connection') }}">@csrf</form>
@endsection
