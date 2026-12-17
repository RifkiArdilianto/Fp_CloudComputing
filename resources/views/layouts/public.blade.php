@php
    $setting = \App\Models\ServerSetting::current();
    $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'cloudcuy — Hosting simpel, harga mahasiswa')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/cloudcuy.css') }}">
</head>
<body>
    <header class="pub-nav">
        <div class="container pub-nav-inner">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-mark">cc</span>
                <span>cloudcuy</span>
            </a>

            <nav class="pub-links">
                <a href="{{ route('packages.hosting') }}">Web hosting</a>
                @if($vpsEnabled)
                    <a href="{{ route('packages.vps') }}">VPS</a>
                @endif
                <a href="{{ route('help.index') }}">Bantuan</a>
            </nav>

            <div class="flex-center">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard') }}" class="btn btn-primary btn-sm">
                        Buka Panel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm">Masuk</a>
                    <a href="{{ route('packages.hosting') }}" class="btn btn-primary btn-sm">Pilih Paket</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="pub-footer">
        <div class="container flex-between" style="flex-wrap: wrap;">
            <div>
                <div class="brand-logo" style="color: #FFFFFF;">
                    <span class="brand-mark">cc</span>
                    <span>cloudcuy</span>
                </div>
                <p class="text-xs mt-1" style="color: #D1FAE5;">
                    Web Hosting &amp; Control Panel — Final Project Komputasi Awan.
                </p>
            </div>
            <div class="flex-center text-sm" style="gap: 18px; color: #D1FAE5;">
                <a href="{{ route('packages.hosting') }}">Paket</a>
                @if($vpsEnabled)
                    <a href="{{ route('packages.vps') }}">VPS</a>
                @endif
                <a href="{{ route('help.index') }}">Bantuan</a>
                <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </footer>

    <x-toast />
    <script src="{{ asset('assets/js/cloudcuy.js') }}"></script>
    @stack('scripts')
</body>
</html>
