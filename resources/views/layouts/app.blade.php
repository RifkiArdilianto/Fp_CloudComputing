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
    <link rel="stylesheet" href="{{ asset('assets/css/panel.css') }}">
</head>
<body>
    <div class="panel-shell {{ auth()->user()->isAdmin() ? 'admin' : '' }}">
        @include('partials.sidebar', ['setting' => $setting])

        <div class="panel-main">
            @include('partials.topbar', ['setting' => $setting])

            <main class="panel-content">
                @if($errors->any())<p role="alert" class="form-error mb-2">{{ $errors->first() }}</p>@endif
                @yield('content')
            </main>
        </div>
    </div>

    <x-toast />
    <script src="{{ asset('assets/js/cloudcuy.js') }}"></script>
    @stack('scripts')
</body>
</html>
