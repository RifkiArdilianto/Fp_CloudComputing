@extends('layouts.app')

@section('title', 'VPS LXD — cloudcuy User')
@section('page_title', 'VPS')

@section('content')
@forelse($containers as $ct)
    <div class="heading">
        <div>
            <h1>{{ $ct->service?->label ?? $ct->container_name }}</h1>
            <p class="text-sm text-muted">
                VPS {{ $ct->os_image }}, aktif sampai {{ $ct->service?->expires_at?->locale('id')->translatedFormat('j F Y') ?? '-' }}.
            </p>
        </div>
        <div class="flex-center">
            <form action="{{ route('client.vps.action', $ct) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="restart">
                <button type="submit" class="btn">Restart</button>
            </form>
            <form action="{{ route('client.vps.action', $ct) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="{{ $ct->status === 'running' ? 'stop' : 'start' }}">
                <button type="submit" class="btn btn-green">
                    {{ $ct->status === 'running' ? 'Matikan' : 'Nyalakan' }}
                </button>
            </form>
        </div>
    </div>

    <div class="cc-card flex-between mb-3">
        <div><h3>{{ $ct->status === 'running' ? 'Menyala' : 'Mati' }}</h3>Waktu aktif {{ floor($ct->uptime_seconds / 86400) }} hari</div>
        <div class="grid-3">
            <div>IP internal<br><strong>{{ $ct->ip_address }}</strong></div>
            <div>CPU<br><strong>{{ $ct->service?->package?->cpu_cores ?? 1 }} core bersama</strong></div>
            <div>Container<br><strong>{{ $ct->container_name }}</strong></div>
        </div>
    </div>
    <div class="grid-3 mb-3">
        <x-progress-quota class="cc-card" label="RAM" highlight :used="$ct->ram_used_mb" :total="$ct->ram_mb" unit="MB" />
        <x-progress-quota class="cc-card" label="Disk" :used="round($ct->disk_used_mb / 1024, 1)" :total="$ct->disk_gb" unit="GB" />
        <x-progress-quota class="cc-card" label="CPU" :used="$ct->cpu_percent" :total="100" unit="%" />
    </div>

    <div class="split detail mb-3">
        <div class="cc-card">
            <h3 style="margin: 0 0 8px;">Masuk lewat SSH</h3>
            <p class="text-sm text-muted mb-2">VPS ada di belakang Cloudflare, jadi SSH lewat terowongan <code>cloudflared</code>:</p>
            @php $sshCmd = 'ssh -o ProxyCommand="cloudflared access ssh --hostname %h" root@' . ($ct->ssh_hostname ?? $ct->container_name . '.cloudcuy.my.id'); @endphp
            <div class="console-box text-xs mb-2">{{ $sshCmd }}</div>
            <button type="button" class="btn" data-copy="{{ $sshCmd }}">Salin perintah</button>
        </div>

        <form action="{{ route('client.vps.action', $ct) }}" method="POST" class="cc-card" onsubmit="return confirm('Semua data di VPS akan terhapus! Yakin pasang ulang?')">
            @csrf
            <input type="hidden" name="action" value="reinstall">
            <h3 style="margin: 0 0 8px;">Pasang ulang sistem</h3>
            <div class="form-group">
                <label class="form-label">Sistem operasi</label>
                <select name="os_image" class="form-control">
                    <option value="ubuntu-24.04" {{ $ct->os_image === 'ubuntu-24.04' ? 'selected' : '' }}>Ubuntu 24.04</option>
                    <option value="debian-12" {{ $ct->os_image === 'debian-12' ? 'selected' : '' }}>Debian 12</option>
                </select>
            </div>
            <p class="text-sm text-muted mb-2">Semua data di VPS akan terhapus.</p>
            <button type="submit" class="btn">Pasang ulang</button>
        </form>
    </div>
@empty
    <div class="cc-card">
        <h3 style="margin: 0 0 6px;">Belum ada VPS aktif</h3>
        <p class="text-sm text-muted">Pesan paket VPS dari halaman katalog untuk mulai menggunakan container LXD.</p>
    </div>
@endforelse
@endsection
