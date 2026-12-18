@php
    $setting = \App\Models\ServerSetting::current();
    $vpsEnabled = $setting?->feature_vps_enabled ?? config('services.panel.features.vps', false);
    $checkout = request()->routeIs('checkout.create', 'checkout.pay');
    $step = request()->routeIs('checkout.pay') ? 2 : 1;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'cloudcuy — Hosting simpel, harga mahasiswa')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/cloudcuy.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/store.css') }}">
</head>
<body>
<header class="pub-nav {{ $checkout ? 'compact' : '' }}">
    <div class="container flex-between">
        <x-logo />
        @if($checkout)
            <div class="steps">
                @foreach(['Pesanan','Pembayaran','Aktif'] as $label)
                    <span class="flex-center"><b class="number {{ $step > $loop->iteration ? 'green' : ($step === $loop->iteration ? 'yellow' : '') }}">{{ $loop->iteration }}</b>{{ $label }}</span>
                @endforeach
            </div>
        @else
            <nav>
                <a href="{{ route('packages.hosting') }}">Web hosting</a>
                @if($vpsEnabled)<a href="{{ route('packages.vps') }}">VPS</a>@endif
                <a href="{{ route('help.index') }}">Bantuan</a>
                @auth
                    <a class="btn btn-green" href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'client.dashboard') }}">Buka panel</a>
                @else
                    <a class="btn btn-green" href="{{ route('login') }}">Masuk</a>
                @endauth
            </nav>
        @endif
    </div>
</header>
<main>@yield('content')</main>
@unless($checkout)
    <footer class="green">
        <div class="container flex-between">
            <x-logo />
            <span>Final project Komputasi Awan, Teknik Informatika semester 7</span>
            <nav>
                <a href="{{ route('packages.hosting') }}">Paket</a>
                <a href="{{ route('help.index') }}">Bantuan</a>
                <a href="{{ route('login') }}">Masuk</a>
            </nav>
        </div>
    </footer>
@endunless
<x-toast />
<script src="{{ asset('assets/js/cloudcuy.js') }}"></script>
@stack('scripts')
</body>
</html>
