@extends('layouts.public')
@section('title', 'Pilih paket — cloudcuy')

@section('content')
@php
    $vpsEnabled = $setting?->feature_vps_enabled ?? config('services.panel.features.vps', false);
@endphp
<div class="container store-page">
    <div class="heading">
        <div>
            <h1>Pilih <mark>yang pas</mark> aja</h1>
            <p>{{ $vps ? 'Container LXD sendiri dengan akses root, bebas dipasang apa saja.' : 'Tinggal upload file, server kami yang urus.' }}</p>
        </div>
        @if($vpsEnabled)
            <nav class="tabs">
                <a href="{{ route('packages.hosting') }}" @unless($vps) aria-current="page" @endunless>Web hosting</a>
                <a href="{{ route('packages.vps') }}" @if($vps) aria-current="page" @endif>VPS</a>
            </nav>
        @endif
    </div>
    @php
        $features = $vps ? ['RAM','Disk','CPU','Sistem operasi','Akses root','Alamat IP','Akses dari luar']
            : ['Website','Disk','Database MariaDB','Akun FTP','SSL','Subdomain '.($setting?->primary_domain ?? 'cloudcuy.my.id'),'Domain sendiri'];
    @endphp
    <div class="cc-table-wrap comparison">
        <table>
            <thead><tr>
                <th>Paket {{ $vps ? 'VPS' : 'hosting' }}</th>
                @foreach($packages as $pkg)
                    <th @class(['yellow'=>$pkg->is_popular])><h3>{{ $pkg->name }}</h3><span class="price">Rp{{ number_format($pkg->price_monthly,0,',','.') }}</span> / bulan</th>
                @endforeach
            </tr></thead>
            <tbody>
                @foreach($features as $index=>$feature)
                    <tr><th>{{ $feature }}</th>
                    @foreach($packages as $pkg)
                        @php
                            $disk = ($pkg->disk_mb / 1024).' GB';
                            $values = $vps
                                ? [$pkg->ram_mb >= 1024 ? ($pkg->ram_mb/1024).' GB' : $pkg->ram_mb.' MB',$disk,$pkg->cpu_cores.' core bersama','Ubuntu atau Debian','Ya','IP internal statis','Lewat Cloudflare']
                                : [$pkg->max_websites,$disk,$pkg->max_databases,$pkg->max_ftp_accounts,'Gratis','Gratis','Bisa'];
                        @endphp
                        <td @class(['popular'=>$pkg->is_popular])>{{ $values[$index] }}</td>
                    @endforeach
                    </tr>
                @endforeach
                <tr><th></th>
                    @forelse($packages as $pkg)
                        <td @class(['popular'=>$pkg->is_popular])><a class="btn btn-block {{ $pkg->is_popular ? 'btn-primary' : '' }}" href="{{ route('checkout.create',$pkg->slug) }}" aria-label="Pilih {{ $pkg->name }}">Pilih</a></td>
                    @empty
                        <td>Paket belum tersedia.</td>
                    @endforelse
                </tr>
            </tbody>
        </table>
    </div>
    <p>Pembayaran bulanan, 3 bulan, 6 bulan, atau setahun. Hubungi admin untuk naik paket.</p>
</div>
@endsection
