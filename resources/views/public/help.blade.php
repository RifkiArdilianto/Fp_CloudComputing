@extends('layouts.public')

@section('title', 'Bantuan & FAQ — cloudcuy')

@section('content')
<section style="padding: 40px 0;">
    <div class="container">
        <h1 style="margin: 0; font-size: 2rem; font-weight: 800;">Lagi bingung soal apa?</h1>
        <p class="text-muted text-sm mt-1">Cek jawaban di bawah dulu. Belum ketemu? Tanya admin langsung.</p>

        <div class="grid-3 mt-3">
            <div class="cc-card-flat" style="background: var(--cc-peach-soft);">
                <strong>Mulai online</strong>
                <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Upload file, pasang WordPress, dan sambungkan domain.</p>
            </div>
            <div class="cc-card-flat" style="background: var(--cc-blue-soft);">
                <strong>Bayar dan tagihan</strong>
                <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Cara bayar, kirim bukti, dan perpanjang layanan.</p>
            </div>
            <div class="cc-card-flat" style="background: var(--cc-green-soft);">
                <strong>Panel &amp; Database</strong>
                <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Kelola MariaDB, akun FTP, dan SSL otomatis.</p>
            </div>
        </div>

        <div class="grid-2 mt-4" style="grid-template-columns: 1.35fr 1fr; align-items: start;">
            <div class="cc-card" style="display: grid; gap: 14px;">
                <div>
                    <strong>Gimana cara upload website?</strong>
                    <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Buka panel, pilih File dan FTP, masuk ke folder website, lalu klik Upload file. File utamanya dinamai <code>index.html</code> atau <code>index.php</code>.</p>
                </div>
                <div>
                    <strong>Berapa lama sampai layanan aktif?</strong>
                    <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Begitu bukti bayar QRIS/transfer dicek admin, layanan otomatis aktif dan siap dipakai.</p>
                </div>
                <div>
                    <strong>Cara menyambungkan domain sendiri?</strong>
                    <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Arahkan Nameserver domain ke <code>{{ $setting?->nameserver_1 ?? 'ns1.cloudcuy.my.id' }}</code> dan <code>{{ $setting?->nameserver_2 ?? 'ns2.cloudcuy.my.id' }}</code>, lalu klik Cek dan sambungkan di menu Website.</p>
                </div>
                <div>
                    <strong>Bisa naik paket di tengah bulan?</strong>
                    <p class="text-sm text-muted mt-1" style="margin-bottom: 0;">Bisa, hubungi admin lewat tiket bantuan untuk upgrade kuota.</p>
                </div>
            </div>

            <div class="cc-card">
                <h3 style="margin: 0 0 12px;">Tanya admin</h3>
                <form action="{{ route('help.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-control" placeholder="Nama kamu" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pertanyaan</label>
                        <textarea name="question" rows="4" class="form-control" placeholder="Ceritain masalahnya..." required>{{ old('question') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Kirim pertanyaan</button>
                </form>
                @if($setting?->support_whatsapp)
                    <p class="text-xs text-muted mt-2" style="text-align: center; margin-bottom: 0;">
                        Atau WhatsApp ke <strong>{{ $setting->support_whatsapp }}</strong>
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
