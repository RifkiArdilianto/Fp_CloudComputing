@php
    $user = auth()->user();
    $isAdmin = $user && $user->isAdmin();
    $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));
    $driver = $setting?->driver ?? config('services.panel.driver', 'mock');
@endphp

<aside id="panel-sidebar" class="panel-sidebar">
    <div>
        <div class="flex-between" style="padding: 4px 6px;">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('client.dashboard') }}" class="brand-logo" style="color: #FFFFFF;">
                <span class="brand-mark">cc</span>
                <span>cloudcuy</span>
            </a>
            <x-status-badge color="yellow">{{ $isAdmin ? 'Admin' : 'User' }}</x-status-badge>
        </div>

        <nav class="sidebar-nav">
            @if($isAdmin)
                <div class="sidebar-section">Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Ringkasan</a>
                <a href="{{ route('admin.clients.index') }}" class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">Pelanggan</a>
                <a href="{{ route('admin.orders-packages.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders-packages.*') ? 'active' : '' }}">Pesanan &amp; Paket</a>

                <div class="sidebar-section">Infrastruktur</div>
                <a href="{{ route('admin.server.index') }}" class="sidebar-link {{ request()->routeIs('admin.server.index') ? 'active' : '' }}">Server</a>
                <a href="{{ route('admin.server.logs') }}" class="sidebar-link {{ request()->routeIs('admin.server.logs') ? 'active' : '' }}">Log Server</a>

                <div class="sidebar-section">Layanan</div>
                <a href="{{ route('admin.tickets.index') }}" class="sidebar-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">Tiket Bantuan</a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Pengaturan</a>
            @else
                <div class="sidebar-section">Panel Hosting</div>
                <a href="{{ route('client.dashboard') }}" class="sidebar-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">Ringkasan</a>
                <a href="{{ route('client.websites.index') }}" class="sidebar-link {{ request()->routeIs('client.websites.*') ? 'active' : '' }}">Website</a>
                <a href="{{ route('client.files.index') }}" class="sidebar-link {{ request()->routeIs('client.files.*') ? 'active' : '' }}">File dan FTP</a>
                <a href="{{ route('client.databases.index') }}" class="sidebar-link {{ request()->routeIs('client.databases.*') ? 'active' : '' }}">Database</a>
                @if($vpsEnabled)
                    <a href="{{ route('client.vps.index') }}" class="sidebar-link {{ request()->routeIs('client.vps.*') ? 'active' : '' }}">VPS</a>
                @endif

                <div class="sidebar-section">Billing &amp; Akun</div>
                <a href="{{ route('client.invoices.index') }}" class="sidebar-link {{ request()->routeIs('client.invoices.*') ? 'active' : '' }}">Tagihan</a>
                <a href="{{ route('client.tickets.index') }}" class="sidebar-link {{ request()->routeIs('client.tickets.*') ? 'active' : '' }}">Bantuan</a>
                <a href="{{ route('client.account.index') }}" class="sidebar-link {{ request()->routeIs('client.account.*') ? 'active' : '' }}">Akun</a>
            @endif
        </nav>
    </div>

    <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.18);">
        @if($isAdmin)
            <div style="background: rgba(0,0,0,0.22); border-radius: 10px; padding: 10px 12px; margin-bottom: 12px; font-size: 0.76rem;">
                <div style="font-weight: 700; color: #A7F3D0; margin-bottom: 4px;">STATUS NODE LXD</div>
                <div>Node: <strong>{{ $setting?->node_name ?? 'hosting-server' }}</strong></div>
                <div>IP: <span class="font-mono">{{ $setting?->node_ip ?? '10.153.204.112' }}</span></div>
                <div class="mt-1">
                    <span style="color: #4ADE80;">●</span> {{ $driver === 'api' ? 'Live API Mode' : 'Mock Mode' }}
                </div>
            </div>
        @endif

        <div class="text-xs" style="color: #D1FAE5;">
            <div style="font-weight: 700; color: #FFFFFF;">{{ $user?->name }}</div>
            <div>{{ $user?->email }}</div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-block" style="background: rgba(255,255,255,0.12); color: #fff; border-color: rgba(255,255,255,0.25);">
                Keluar
            </button>
        </form>
    </div>
</aside>
