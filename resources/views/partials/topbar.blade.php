@php
    $driver = $setting?->driver ?? config('services.panel.driver', 'mock');
@endphp

<header class="panel-topbar">
    <div class="flex-center">
        <button id="sidebar-toggle" type="button" class="btn btn-sm" aria-label="Menu">☰</button>
        <strong style="font-size: 0.98rem;">@yield('page_title', 'Dashboard')</strong>
    </div>

    <div class="flex-center">
        @if(auth()->user()?->isAdmin())
            <x-status-badge :color="$driver === 'api' ? 'green' : 'yellow'">
                {{ $driver === 'api' ? 'LIVE API' : 'MOCK MODE' }}
            </x-status-badge>
        @endif
        <a href="{{ route('home') }}" class="btn btn-sm">Lihat Website</a>
    </div>
</header>
