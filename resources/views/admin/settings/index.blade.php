@extends('layouts.app')

@section('title', 'Pengaturan & Koneksi Server — cloudcuy Admin')
@section('page_title', 'Pengaturan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Pengaturan</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Koneksi server fisik, pembayaran, kontak, dan aturan layanan.</p>
    </div>
    <form action="{{ route('admin.settings.test-connection') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary btn-sm">Test Connection (Ping Server)</button>
    </form>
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

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="grid-2" style="align-items: start;">
        <div class="cc-card">
            <h3 style="margin: 0 0 12px;">Koneksi Server Fisik (Mock vs Live API)</h3>
            <div class="form-group">
                <label class="form-label">Mode Driver</label>
                <select name="driver" class="form-control">
                    <option value="mock" {{ $setting->driver === 'mock' ? 'selected' : '' }}>MOCK (Simulasi Lokal Windows)</option>
                    <option value="api" {{ $setting->driver === 'api' ? 'selected' : '' }}>LIVE API (Server Fisik Ubuntu)</option>
                </select>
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
        </div>

        <div class="cc-card">
            <h3 style="margin: 0 0 12px;">Kontak &amp; Domain Utama</h3>
            <div class="form-group">
                <label class="form-label">Domain utama</label>
                <input type="text" name="primary_domain" value="{{ old('primary_domain', $setting->primary_domain ?? 'cloudcuy.my.id') }}" class="form-control" required>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nameserver 1</label>
                    <input type="text" name="nameserver_1" value="{{ old('nameserver_1', $setting->nameserver_1 ?? 'ns1.cloudcuy.my.id') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nameserver 2</label>
                    <input type="text" name="nameserver_2" value="{{ old('nameserver_2', $setting->nameserver_2 ?? 'ns2.cloudcuy.my.id') }}" class="form-control" required>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Email bantuan</label>
                    <input type="email" name="support_email" value="{{ old('support_email', $setting->support_email ?? 'admin@cloudcuy.my.id') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">WhatsApp admin</label>
                    <input type="text" name="support_whatsapp" value="{{ old('support_whatsapp', $setting->support_whatsapp) }}" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <div class="grid-2 mt-3" style="align-items: start;">
        <div class="cc-card">
            <h3 style="margin: 0 0 12px;">Pembayaran</h3>
            <div class="form-group">
                <label class="form-label">Gambar QRIS</label>
                <input type="file" name="qris_image" class="form-control" accept="image/*">
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Nama bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $setting->bank_name) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor rekening</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $setting->bank_account_number) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Atas nama</label>
                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $setting->bank_account_holder) }}" class="form-control">
                </div>
            </div>
        </div>

        <div class="cc-card">
            <h3 style="margin: 0 0 12px;">Aturan layanan</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tagihan dikirim sebelum jatuh tempo (hari)</label>
                    <input type="number" name="invoice_reminder_days" value="{{ old('invoice_reminder_days', $setting->invoice_reminder_days ?? 7) }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Ditangguhkan setelah telat (hari)</label>
                    <input type="number" name="suspend_grace_days" value="{{ old('suspend_grace_days', $setting->suspend_grace_days ?? 3) }}" class="form-control" required>
                </div>
            </div>
            <label class="flex-center text-sm mb-3" style="gap: 8px; cursor: pointer;">
                <input type="checkbox" name="send_email_reminders" value="1" {{ $setting->send_email_reminders ? 'checked' : '' }}>
                <span>Kirim pengingat lewat email</span>
            </label>
            <button type="submit" class="btn btn-primary btn-block">Simpan semua pengaturan</button>
        </div>
    </div>
</form>
@endsection
