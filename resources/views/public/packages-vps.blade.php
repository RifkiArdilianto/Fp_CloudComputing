@extends('layouts.public')

@section('title', 'Paket VPS LXD — cloudcuy')

@section('content')
<section style="padding: 40px 0;">
    <div class="container">
        <div class="flex-between mb-3" style="flex-wrap: wrap;">
            <div>
                <h1 style="margin: 0; font-size: 2rem; font-weight: 800;">Pilih yang pas aja</h1>
                <p class="text-muted text-sm mt-1">Container LXD sendiri dengan akses root, bebas dipasang apa saja.</p>
            </div>
            <div class="flex-center">
                <a href="{{ route('packages.hosting') }}" class="btn btn-sm">Web hosting</a>
                <a href="{{ route('packages.vps') }}" class="btn btn-primary btn-sm">VPS</a>
            </div>
        </div>

        <div class="cc-card">
            <div class="cc-table-wrap">
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>Paket VPS</th>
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
                            <td><strong>RAM</strong></td>
                            @foreach($packages as $pkg) <td>{{ $pkg->ram_mb >= 1024 ? ($pkg->ram_mb / 1024) . ' GB' : $pkg->ram_mb . ' MB' }}</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Disk</strong></td>
                            @foreach($packages as $pkg) <td>{{ round($pkg->disk_mb / 1024) }} GB</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>CPU</strong></td>
                            @foreach($packages as $pkg) <td>{{ $pkg->cpu_cores }} core bersama</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Sistem operasi</strong></td>
                            @foreach($packages as $pkg) <td>Ubuntu atau Debian</td> @endforeach
                        </tr>
                        <tr>
                            <td><strong>Akses root &amp; IP</strong></td>
                            @foreach($packages as $pkg) <td>Ya • IP internal statis (Cloudflare)</td> @endforeach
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
    </div>
</section>
@endsection
