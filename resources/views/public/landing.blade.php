@extends('layouts.public')
@section('title', 'Hosting simpel, harga mahasiswa — cloudcuy')

@section('content')
@php
    $vpsEnabled = $setting?->feature_vps_enabled ?? config('services.panel.features.vps', false);
@endphp
<section class="band hero">
    <div class="container">
        <div class="intro stack">
            <h1>Hosting simpel,<br>harga<br><mark>mahasiswa.</mark></h1>
            <p>Web hosting dan VPS kecil buat tugas kuliah, portofolio, atau usaha yang baru jalan. Semuanya diatur dari satu panel.</p>
            <div class="flex-center">
                <a class="btn btn-primary btn-lg" href="{{ route('packages.hosting') }}">Lihat paket</a>
                <a class="btn btn-lg" href="{{ route('client.dashboard') }}">Intip panelnya</a>
            </div>
            @if($hostingPackages->isNotEmpty())
                <div class="note">mulai Rp{{ number_format($hostingPackages->min('price_monthly'),0,',','.') }} per bulan, bisa QRIS atau transfer</div>
            @endif
        </div>
        <div class="cc-card sky server-art">
            <x-icon name="star" /><x-icon name="spark" />
            <div class="flex-between"><strong>Server cloudcuy</strong><strong>Tiap kotak terisolasi</strong></div>
            <div class="containers">
                @foreach([1,2,3,4,5,6,7,8,9] as $index)
                    @if($index === 4)
                        <div class="mine"><h2>Yang ini punyamu</h2>namakamu.{{ $setting?->primary_domain ?? 'cloudcuy.my.id' }}<br>RAM, disk, dan file sendiri</div>
                    @else
                        <div>ct-0{{ $index }}</div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
<section class="band peach">
    <div class="container">
        <div class="heading">
            <div><h2>Paket web hosting</h2><p>Semua paket sudah termasuk SSL dan subdomain gratis.</p></div>
            @if($vpsEnabled)<a href="{{ route('packages.vps') }}"><strong>Butuh server sendiri? Lihat VPS</strong></a>@endif
        </div>
        <div class="grid-3 plans">
            @forelse($hostingPackages as $pkg)
                <article class="cc-card stack {{ $pkg->is_popular ? 'yellow' : '' }}">
                    @if($pkg->is_popular)<b class="sticker">paling pas</b>@endif
                    <h3>{{ $pkg->name }}</h3>
                    <p>{{ $pkg->tagline }}</p>
                    <div><span class="price">Rp{{ number_format($pkg->price_monthly,0,',','.') }}</span> / bulan</div>
                    <ul>
                        @foreach([$pkg->max_websites.' website','Disk '.($pkg->disk_mb/1024).' GB',$pkg->max_databases.' database MariaDB',$pkg->max_ftp_accounts.' akun FTP'] as $feature)
                            <li><x-icon name="hero-check" />{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <a class="btn {{ $pkg->is_popular ? 'btn-green' : '' }}" href="{{ route('checkout.create',$pkg->slug) }}">Pilih {{ $pkg->name }}</a>
                </article>
            @empty
                <p>Paket belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
<section class="band" id="panel">
    <div class="container preview">
        <div>
            <h2>Satu panel,<br>nggak perlu hafal<br><mark>perintah Linux</mark></h2>
            @foreach([
                ['folder','Upload file dari browser','Atau sambungkan FileZilla lewat akun FTP.'],
                ['db','Bikin database sekali klik','Nama, user, dan password langsung jadi.'],
                ['globe','Pakai domain sendiri','Belum punya? Pakai subdomain gratis dulu.'],
                ['bill','Tagihan jelas','Jatuh tempo dan riwayat bayar ada di satu halaman.']
            ] as [$icon,$title,$text])
                <div class="feature"><x-icon :name="'hero-'.$icon" /><div><strong>{{ $title }}</strong><p>{{ $text }}</p></div></div>
            @endforeach
        </div>
        <div class="cc-card mint">
            <div class="cc-card stack">
                <div class="flex-between"><div><h3>Cuy Pas</h3>kopisenja.my.id</div><x-status-badge color="green">Aktif</x-status-badge></div>
                <x-progress-quota label="Disk" used="1.2" total="3" unit="GB" highlight />
                <x-progress-quota label="Website" used="2" total="3" />
                <x-progress-quota label="Database" used="2" total="3" />
                <div class="flex-center">
                    <a class="btn btn-green" href="{{ route('client.files.index') }}">Upload file</a>
                    <a class="btn" href="{{ route('client.databases.index') }}">Buat database</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="band sky">
    <div class="container">
        <h2>Dari pesan sampai online</h2>
        <div class="grid-3 how">
            @foreach([
                ['Pilih paket','Tentukan paket dan lama langganan, lalu isi alamat website.'],
                ['Bayar dan kirim bukti','Scan QRIS atau transfer, lalu upload buktinya.'],
                ['Masuk ke panel','Begitu pembayaran dicek admin, layanan aktif dan siap diisi.']
            ] as [$title,$text])
                <div class="cc-card"><b>Langkah {{ $loop->iteration }}</b><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
            @endforeach
        </div>
    </div>
</section>
<section class="band questions">
    <div class="container">
        <div><h2>Sering<br>ditanyain</h2><a href="{{ route('help.index') }}"><strong>Semua bantuan</strong></a></div>
        <x-faq :items="[
            'Bedanya web hosting sama VPS apa?' => 'Web hosting tinggal pakai: kamu upload file, servernya kami yang urus. VPS itu container LXD sendiri dengan akses root, jadi bebas dipasang apa saja tapi dirawat sendiri.',
            'Harus punya domain dulu?' => 'Tidak. Kamu bisa pakai subdomain gratis dari cloudcuy.',
            'Bisa pasang WordPress?' => 'Bisa. Pilih instalasi WordPress saat menambahkan website.',
            'Kalau telat bayar gimana?' => 'Layanan bisa ditangguhkan. Cek jatuh tempo di menu Tagihan atau hubungi admin.'
        ]" />
    </div>
</section>
@endsection
