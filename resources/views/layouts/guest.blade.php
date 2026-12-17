<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk — cloudcuy')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/cloudcuy.css') }}">
</head>
<body>
    <div class="guest-split">
        <div class="guest-left">
            <div>
                <a href="{{ route('home') }}" class="brand-logo" style="color: #FFFFFF;">
                    <span class="brand-mark">cc</span>
                    <span>cloudcuy</span>
                </a>
                <h1 style="font-size: 2.3rem; line-height: 1.15; margin-top: 64px; font-weight: 800; max-width: 380px;">
                    Website, database, dan tagihan, satu panel aja.
                </h1>
                <p class="mt-2" style="color: #D1FAE5; max-width: 380px;">
                    Kelola domain, file website, database MariaDB, hingga tagihan hosting tanpa perlu hafal perintah Linux.
                </p>
            </div>
            <div class="text-xs" style="color: #A7F3D0;">
                cloudcuy.my.id • OpenLiteSpeed + MariaDB + Pure-FTPd + Cloudflare Tunnel
            </div>
        </div>

        <div class="guest-right">
            <div class="guest-card">
                @yield('content')
            </div>
        </div>
    </div>

    <x-toast />
    <script src="{{ asset('assets/js/cloudcuy.js') }}"></script>
</body>
</html>
