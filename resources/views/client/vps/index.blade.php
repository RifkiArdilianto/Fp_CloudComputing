@extends('layouts.app')

@section('title', 'VPS LXD — cloudcuy User')
@section('page_title', 'VPS')

@section('content')
@forelse($containers as $ct)
    <div class="flex-between mb-3" style="flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">{{ $ct->service?->label ?? $ct->container_name }}</h1>
            <p class="text-sm text-muted" style="margin: 2px 0 0;">
                VPS {{ $ct->os_image }}, aktif sampai {{ $ct->service?->expires_at?->format('d F Y') ?? '-' }}.
            </p>
        </div>
        <div class="flex-center">
            <form action="{{ route('client.vps.action', $ct) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="restart">
                <button type="submit" class="btn btn-sm">Restart</button>
            </form>
            <form action="{{ route('client.vps.action', $ct) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="{{ $ct->status === 'running' ? 'stop' : 'start' }}">
                <button type="submit" class="btn btn-sm {{ $ct->status === 'running' ? 'btn-danger' : 'btn-green' }}">
                    {{ $ct->status === 'running' ? 'Matikan' : 'Nyalakan' }}
                </button>
            </form>
        </div>
    </div>

    <div class="cc-card mb-3">
        <div class="flex-between mb-2">
            <x-status-badge :color="$ct->status === 'running' ? 'green' : 'red'">
                {{ $ct->status === 'running' ? 'Menyala' : 'Mati' }}
            </x-status-badge>
            <span class="text-xs text-muted">IP internal <strong class="font-mono">{{ $ct->ip_address }}</strong> • Container <strong class="font-mono">{{ $ct->container_name }}</strong></span>
        </div>
        <div class="grid-3 mt-3">
            <x-progress-quota label="RAM" :used="$ct->ram_used_mb" :total="$ct->ram_mb" unit="MB" />
            <x-progress-quota label="Disk" :used="round($ct->disk_used_mb / 1024, 1)" :total="$ct->disk_gb" unit="GB" />
            <x-progress-quota label="CPU" :used="$ct->cpu_percent" :total="100" unit="%" />
        </div>
    </div>

    <div class="grid-2" style="align-items: start;">
        <div class="cc-card">
            <h3 style="margin: 0 0 8px;">Masuk lewat SSH</h3>
            <p class="text-xs text-muted mb-2">VPS ada di belakang Cloudflare, jadi SSH lewat terowongan <code>cloudflared</code>:</p>
            @php $sshCmd = 'ssh -o ProxyCommand="cloudflared access ssh --hostname %h" root@' . ($ct->ssh_hostname ?? $ct->container_name . '.cloudcuy.my.id'); @endphp
            <div class="console-box text-xs mb-2">{{ $sshCmd }}</div>
            <button type="button" class="btn btn-sm" data-copy="{{ $sshCmd }}">Salin perintah</button>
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
            <p class="text-xs text-muted mb-2">Semua data di VPS akan terhapus.</p>
            <button type="submit" class="btn btn-danger btn-sm">Pasang ulang</button>
        </form>
    </div>
@empty
    <div class="cc-card">
        <h3 style="margin: 0 0 6px;">Belum ada VPS aktif</h3>
        <p class="text-sm text-muted" style="margin: 0;">Pesan paket VPS dari halaman katalog untuk mulai menggunakan container LXD.</p>
    </div>
@endforelse
@endsection
