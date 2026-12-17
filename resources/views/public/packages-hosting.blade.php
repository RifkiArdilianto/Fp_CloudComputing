@extends('layouts.public')

@section('title', 'Paket Web Hosting — cloudcuy')

@section('content')
@php
    $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));
@endphp

<section style="padding: 40px 0;">
    <div class="container">
        <div class="flex-between mb-3" style="flex-wrap: wrap;">
            <div>
                <h1 style="margin: 0; font-size: 2rem; font-weight: 800;">Pilih yang pas aja</h1>
                <p class="text-muted text-sm mt-1">Tinggal upload file, server kami yang urus.</p>
            </div>
            @if($vpsEnabled)
                <div class="flex-center">
                    <a href="{{ route('packages.hosting') }}" class="btn btn-primary btn-sm">Web hosting</a>
                    <a href="{{ route('packages.vps') }}" class="btn btn-sm">VPS</a>
                </div>
            @endif
        </div>

        <div class="cc-card">
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>Paket hosting</th>
                            @foreach($packages as $pkg)
                                <th>
                                    <div style="font-size: 1.05rem; color: var(--cc-ink);">{{ $pkg->name }}</div>
                                    <div style="color: var(--cc-green); font-size: 0.95rem;">Rp{{ number_format($pkg->price_monthly, 0, ',', '.') }} / bln</div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Website</strong></td>
                            @foreach($packages as $pkg) <td>{{ $pkg->max_websites }}</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Disk</strong></td>
                            @foreach($packages as $pkg) <td>{{ round($pkg->disk_mb / 1024, 1) }} GB</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Database MariaDB</strong></td>
                            @foreach($packages as $pkg) <td>{{ $pkg->max_databases }}</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Akun FTP</strong></td>
                            @foreach($packages as $pkg) <td>{{ $pkg->max_ftp_accounts }}</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>SSL &amp; Subdomain {{ $setting?->primary_domain ?? 'cloudcuy.my.id' }}</strong></td>
                            @foreach($packages as $pkg) <td>Gratis</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Domain sendiri</strong></td>
                            @foreach($packages as $pkg) <td>Bisa</td> @endforeach
                        </tr>
                        <tr>
                            <td></td>
                            @foreach($packages as $pkg)
                                <td>
                                    <a href="{{ route('checkout.create', $pkg->slug) }}" class="btn {{ $pkg->is_popular ? 'btn-primary' : '' }} btn-sm">
                                        Pilih
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <p class="text-xs text-muted mt-2">Pembayaran bulanan, 3 bulan, 6 bulan, atau setahun. Paket bisa dinaikkan kapan saja dari panel.</p>
    </div>
</section>
@endsection
