@php
    $admin = $isAdminLogin ?? false;
    $single = $admin || request()->routeIs('password.request');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/cloudcuy.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/store.css') }}">
</head>
<body class="guest {{ $single ? 'single' : '' }} {{ $admin ? 'green' : ($single ? 'sky' : '') }}">
    <header class="{{ $single ? '' : 'green' }}">
        <x-logo />
        @unless($single)
            <h1>Website,<br>database,<br>dan tagihan,<br><mark>satu panel aja.</mark></h1>
            <p>Pengelola server? <a href="{{ route('login', ['as'=>'admin']) }}">Masuk sebagai admin</a></p>
        @endunless
    </header>
    <main class="{{ $single ? 'cc-card' : '' }}">@yield('content')</main>
    <x-toast />
    <script src="{{ asset('assets/js/cloudcuy.js') }}"></script>
</body>
</html>
