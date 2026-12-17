@extends('layouts.app')

@section('title', 'Server & Service Stack — cloudcuy Admin')
@section('page_title', 'Server')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Service Stack Control</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">
            Node: <strong>{{ $metrics['node_name'] ?? 'hosting-server' }}</strong> • IP: <code class="font-mono">{{ $metrics['node_ip'] ?? '10.153.204.112' }}</code> • Uptime: {{ $metrics['uptime'] ?? '-' }}
        </p>
    </div>
    <a href="{{ route('admin.server.logs') }}" class="btn btn-sm">Lihat log</a>
</div>

<div class="grid-3 mb-3">
    <div class="cc-card">
        <x-progress-quota label="CPU" :used="$metrics['cpu_percent'] ?? 23" :total="100" unit="%" />
    </div>
    <div class="cc-card">
        <x-progress-quota label="RAM" :used="round(($metrics['ram_used_mb'] ?? 1740) / 1024, 1)" :total="round(($metrics['ram_total_mb'] ?? 3072) / 1024, 1)" unit="GB" />
    </div>
    <div class="cc-card">
        <x-progress-quota label="Disk" :used="$metrics['disk_used_gb'] ?? 14.2" :total="$metrics['disk_total_gb'] ?? 40" unit="GB" />
    </div>
</div>

<div class="grid-2 mb-3">
    @foreach($metrics['services'] ?? [] as $svc)
        @if($svc['key'] === 'powerdns' && !($setting?->feature_powerdns_enabled ?? false))
            @continue
        @endif
        <div class="cc-card">
            <div class="flex-between mb-2">
                <div>
                    <h3 style="margin: 0; font-size: 1.08rem; font-weight: 800;">{{ $svc['name'] }}</h3>
                    <div class="text-xs text-muted">{{ $svc['subtitle'] }}</div>
                </div>
                <x-status-badge :color="$svc['status'] === 'running' ? 'green' : 'yellow'">
                    {{ $svc['status'] === 'running' ? 'Running' : 'Standby' }}
                </x-status-badge>
            </div>

            <div class="cc-card-flat text-xs mb-3" style="background: #F9FAFB; padding: 10px 12px;">
                <div>Port: <strong>{{ $svc['port'] }}</strong> | RAM: <strong>{{ $svc['ram_mb'] }} MB</strong> | Ver: <strong>{{ $svc['version'] }}</strong></div>
                <div class="text-muted mt-1">{{ $svc['detail'] }}</div>
            </div>

            <div class="grid-2" style="gap: 10px;">
                <form action="{{ route('admin.server.service', $svc['key']) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="restart">
                    <button type="submit" class="btn btn-sm btn-block">Restart</button>
                </form>
                <form action="{{ route('admin.server.service', $svc['key']) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="{{ $svc['status'] === 'running' ? 'stop' : 'start' }}">
                    <button type="submit" class="btn btn-sm btn-block {{ $svc['status'] === 'running' ? '' : 'btn-green' }}">
                        {{ $svc['status'] === 'running' ? 'Stop Service' : 'Start Service' }}
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>

@if($vpsEnabled)
    <div class="cc-card mb-3">
        <div class="flex-between mb-3">
            <h3 style="margin: 0;">Container VPS (LXD)</h3>
            <button type="button" class="btn btn-primary btn-sm" data-modal-open="modal-create-container">+ Buat container</button>
        </div>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Container</th>
                        <th>Pemilik</th>
                        <th>IP statis</th>
                        <th>RAM</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($containers as $ct)
                        <tr>
                            <td><strong class="font-mono">{{ $ct->container_name }}</strong></td>
                            <td>{{ $ct->user?->name }}</td>
                            <td class="font-mono">{{ $ct->ip_address }}</td>
                            <td>{{ $ct->ram_used_mb }} / {{ $ct->ram_mb }} MB</td>
                            <td><x-status-badge :color="$ct->status === 'running' ? 'green' : 'red'">{{ ucfirst($ct->status) }}</x-status-badge></td>
                            <td><button type="button" class="btn btn-sm" data-modal-open="modal-ct-{{ $ct->id }}">Kelola</button></td>
                        </tr>

                        <x-modal id="modal-ct-{{ $ct->id }}" title="Kelola {{ $ct->container_name }}">
                            <div class="text-sm mb-3">
                                <div>OS: <strong>{{ $ct->os_image }}</strong> • IP: <code class="font-mono">{{ $ct->ip_address }}</code></div>
                                <div>SSH Host: <code class="font-mono">{{ $ct->ssh_hostname }}</code></div>
                            </div>
                            <div class="grid-2" style="gap: 10px;">
                                @foreach(['start' => 'Start', 'restart' => 'Restart', 'stop' => 'Stop', 'delete' => 'Hapus'] as $act => $lbl)
                                    <form action="{{ route('admin.server.containers.manage', $ct) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="{{ $act }}">
                                        <button type="submit" class="btn btn-sm btn-block {{ $act === 'delete' ? 'btn-danger' : '' }}">{{ $lbl }}</button>
                                    </form>
                                @endforeach
                            </div>
                        </x-modal>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada container VPS.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-create-container" title="Buat Container VPS">
        <form action="{{ route('admin.server.containers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Pemilik</label>
                <select name="user_id" class="form-control" required>
                    @foreach($clients as $cl)
                        <option value="{{ $cl->id }}">{{ $cl->name }} ({{ $cl->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Paket VPS</label>
                    <select name="hosting_package_id" class="form-control" required>
                        @foreach($vpsPackages as $vp)
                            <option value="{{ $vp->id }}">{{ $vp->name }} ({{ $vp->ram_mb }} MB)</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Sistem operasi</label>
                    <select name="os_image" class="form-control" required>
                        <option value="ubuntu-24.04">Ubuntu 24.04</option>
                        <option value="debian-12">Debian 12</option>
                    </select>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nama container</label>
                    <input type="text" name="container_name" class="form-control" placeholder="ct-nama-256" required>
                </div>
                <div class="form-group">
                    <label class="form-label">IP statis</label>
                    <input type="text" name="ip_address" class="form-control" value="10.10.0.23" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Buat container</button>
        </form>
    </x-modal>
@endif

<div class="cc-card">
    <div class="flex-between">
        <div>
            <strong>Akses publik (Cloudflare Tunnel)</strong>
            <div class="text-sm text-muted mt-1">{{ $setting?->primary_domain ?? 'cloudcuy.my.id' }} dan semua subdomainnya diarahkan Cloudflare ke node ini.</div>
        </div>
        <x-status-badge color="green">Terhubung</x-status-badge>
    </div>
</div>
@endsection
