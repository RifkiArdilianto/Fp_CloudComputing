@extends('layouts.public')
@section('title', 'Bantuan — cloudcuy')

@section('content')
<div class="container store-page help">
    <div class="heading"><div><h1>Lagi <mark>bingung</mark> soal apa?</h1><p>Cek jawaban di bawah dulu. Belum ketemu? Tanya admin langsung.</p></div></div>
    <div class="grid-3">
        @foreach([
            ['peach','upload','Mulai online','Upload file, pasang WordPress, dan sambungkan domain.'],
            ['sky','hero-bill','Bayar dan tagihan','Cara bayar, kirim bukti, dan perpanjang layanan.'],
            ['mint','help-box','Pakai VPS','Masuk lewat SSH, restart, dan pasang ulang sistem.']
        ] as [$color,$icon,$title,$text])
            <div class="cc-card {{ $color }}"><x-icon :name="$icon" /><h3>{{ $title }}</h3>{{ $text }}</div>
        @endforeach
    </div>
    <div class="split">
        <x-faq :items="[
            'Gimana cara upload website?' => 'Buka panel, pilih File dan FTP, masuk ke folder website, lalu klik Upload file. File utamanya dinamai index.html atau index.php.',
            'Berapa lama sampai layanan aktif?' => 'Layanan aktif setelah admin memverifikasi bukti pembayaran.',
            'Cara menyambungkan domain sendiri?' => 'Ikuti panduan nameserver di menu Website, lalu tambahkan domain kamu.',
            'Bisa naik paket di tengah bulan?' => 'Buat tiket bantuan untuk meminta perubahan paket.',
            'VPS bisa diakses dari mana aja?' => 'Gunakan alamat SSH yang tertera di menu VPS.'
        ]" />
        <form class="cc-card stack" action="{{ route('help.submit') }}" method="POST">
            @csrf
            <h3>Tanya admin</h3>
            <x-field label="Nama" name="name" placeholder="Nama kamu" :value="auth()->user()?->name" required />
            <x-field label="Email" name="email" type="email" placeholder="nama@email.com" :value="auth()->user()?->email" required />
            <label><span class="form-label">Pertanyaan</span><textarea name="question" class="form-control" rows="4" maxlength="2000" required placeholder="Ceritain masalahnya">{{ old('question') }}</textarea></label>
            @error('question')<p class="form-error">{{ $message }}</p>@enderror
            <button class="btn btn-primary">Kirim pertanyaan</button>
            @if($setting?->support_whatsapp)<p>Atau WhatsApp ke <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->support_whatsapp) }}">{{ $setting->support_whatsapp }}</a></p>@endif
        </form>
    </div>
</div>
@endsection
