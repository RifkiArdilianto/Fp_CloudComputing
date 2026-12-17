@php
    $setting = \App\Models\ServerSetting::current();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel — cloudcuy')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/cloudcuy.css') }}">
</head>
<body>
    <div class="panel-shell">
        @include('partials.sidebar', ['setting' => $setting])

        <div class="panel-main">
            @include('partials.topbar', ['setting' => $setting])

            <main class="panel-content">
                @yield('content')
            </main>
        </div>
    </div>

    <x-toast />
    <script src="{{ asset('assets/js/cloudcuy.js') }}"></script>
    @stack('scripts')
</body>
</html>
