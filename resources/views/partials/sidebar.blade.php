@php
    $user = auth()->user();
    $admin = $user->isAdmin();
    $links = $admin ? [
        ['home','Ringkasan','dashboard'], ['users','Pelanggan','clients.index'],
        ['bill','Pesanan dan paket','orders-packages.index'], ['server','Server','server.index'],
        ['chat','Tiket bantuan','tickets.index'], ['gear','Pengaturan','settings.index']
    ] : [
        ['home','Ringkasan','dashboard'], ['globe','Website','websites.index'],
        ['folder','File dan FTP','files.index'], ['db','Database','databases.index'],
        ['box','VPS','vps.index'], ['bill','Tagihan','invoices.index'],
        ['chat','Bantuan','tickets.index'], ['user','Akun','account.index']
    ];
@endphp
<aside id="panel-sidebar" class="panel-sidebar">
    <div class="flex-between"><x-logo /><small>{{ $admin ? 'Admin' : 'User' }}</small></div>
    <nav>
        @foreach($links as [$icon,$label,$route])
            @continue($icon === 'box' && !($setting?->feature_vps_enabled ?? config('services.panel.features.vps')))
            @php
                $prefix = $admin ? 'admin.' : 'client.';
                $active = request()->routeIs($prefix.explode('.', $route)[0].'*');
            @endphp
            <a href="{{ route($prefix.$route) }}" @if($active) aria-current="page" @endif>
                <x-icon :name="($admin && !$active ? 'admin-' : '').$icon" />{{ $label }}
            </a>
        @endforeach
    </nav>
    <div class="sidebar-footer">
        <form class="flex-between" method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="sidebar-account">
                <div class="sidebar-name">
                    <span title="{{ $user->name }}">{{ $user->name }}</span>
                    @if($admin)
                        <x-server-mode :setting="$setting" />
                    @endif
                </div>
                <small>{{ $user->email }}</small>
            </div>
            <button aria-label="Keluar" title="Keluar"><x-icon :name="$admin ? 'admin-out' : 'out'" /></button>
        </form>
    </div>
</aside>
<button class="dismiss" aria-label="Tutup menu"></button>
