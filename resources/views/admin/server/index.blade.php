@extends('layouts.app')

@section('title', 'Server & Service Stack — cloudcuy Admin')
@section('page_title', 'Server')

@section('content')
@if($vpsEnabled && request('container') === 'baru')
    @include('admin.server.create')
@else
<div class="heading">
    <div>
        <h1>Server</h1>
        <p>{{ $metrics['node_name'] ?? $setting?->node_name }} · {{ $metrics['node_ip'] ?? $setting?->node_ip }} · Uptime {{ $metrics['uptime'] ?? '—' }} · {{ ($setting?->driver ?: config('services.panel.driver')) === 'api' ? 'Live Server' : 'Simulasi' }}</p>
    </div>
    <a class="btn" href="{{ route('admin.server.logs') }}">Lihat log</a>
</div>
<div class="grid-3 mb-3">@include('partials.metrics',['cards'=>true])</div>
<h3 class="mb-2">Service</h3>
<div class="cc-table-wrap mb-3">
    <table class="cc-table service-table">
        <thead><tr><th>Service</th><th>Port</th><th>RAM</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($metrics['services'] ?? [] as $svc)
                @continue($svc['key'] === 'powerdns' && !$setting?->feature_powerdns_enabled)
                @php
                    $running = $svc['status'] === 'running';
                @endphp
                <tr>
                    <td>
                        <details>
                            <summary>{{ $svc['name'] }}</summary>
                            <small>{{ $svc['version'] ?? '' }} · {{ $svc['detail'] ?? '' }}</small>
                        </details>
                        <small>{{ $svc['subtitle'] }}</small>
                    </td>
                    <td>{{ $svc['port'] }}</td><td>{{ $svc['ram_mb'] }} MB</td>
                    <td>
                        <x-status-badge :color="$running ? 'green' : 'yellow'">
                            {{ $running ? 'Jalan' : ($svc['status'] === 'stopped' ? 'Berhenti' : $svc['status']) }}
                        </x-status-badge>
                    </td>
                    <td>
                        <form class="service-actions" action="{{ route('admin.server.service', $svc['key']) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm" name="action" value="restart" aria-label="Restart {{ $svc['name'] }}">Restart</button>
                            @if($running)
                                <button type="button" class="btn btn-sm stop-service" aria-label="Stop Service {{ $svc['name'] }}"
                                    aria-haspopup="dialog" onclick="this.form.querySelector('dialog').showModal()">Stop Service</button>
                                <dialog class="cc-modal" aria-labelledby="stop-title-{{ $loop->index }}">
                                    <h3 id="stop-title-{{ $loop->index }}" class="mb-2">Hentikan {{ $svc['name'] }}?</h3>
                                    <p class="mb-3">Pengguna bisa kehilangan akses sampai layanan dinyalakan kembali.</p>
                                    <div class="flex-between">
                                        <button type="button" class="btn btn-sm" autofocus onclick="this.closest('dialog').close()">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-danger" name="action" value="stop">Ya, hentikan</button>
                                    </div>
                                </dialog>
                            @else
                                <button type="submit" class="btn btn-sm btn-green" name="action" value="start" aria-label="Start Service {{ $svc['name'] }}">Start Service</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Data service belum tersedia.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@if($vpsEnabled)
    <div class="mb-3">
        <div class="flex-between mb-2">
            <h3>Container VPS</h3>
            <a class="btn btn-sm" href="{{ route('admin.server.index',['container'=>'baru']) }}"><x-icon name="plus" />Buat container</a>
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
                            <td><strong>{{ $ct->container_name }}</strong></td>
                            <td>{{ $ct->user?->name }}</td>
                            <td>{{ $ct->ip_address }}</td>
                            <td>{{ $ct->ram_used_mb }} dari {{ $ct->ram_mb }} MB</td>
                            <td><x-status-badge :color="$ct->status === 'running' ? 'green' : 'red'">{{ $ct->status === 'running' ? 'Menyala' : 'Mati' }}</x-status-badge></td>
                            <td><button type="button" class="btn btn-sm" data-modal-open="modal-ct-{{ $ct->id }}">Kelola</button></td>
                        </tr>

                        <x-modal id="modal-ct-{{ $ct->id }}" title="Kelola {{ $ct->container_name }}">
                            <div class="text-sm mb-3">
                                <div>OS: <strong>{{ $ct->os_image }}</strong> • IP: <code >{{ $ct->ip_address }}</code></div>
                                <div>SSH Host: <code >{{ $ct->ssh_hostname }}</code></div>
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

@endif
@php
    $connected = collect($metrics['services'] ?? [])->firstWhere('key','cloudflared');
@endphp
<div class="cc-card">
    <div class="flex-between mb-2">
        <h3>Akses publik</h3>
        <x-status-badge :color="($connected['status'] ?? '') === 'running' ? 'green' : 'gray'">{{ ($connected['status'] ?? '') === 'running' ? 'Terhubung' : 'Tidak terhubung' }}</x-status-badge>
    </div>
    <p>{{ $setting?->primary_domain }} dan semua subdomainnya diarahkan Cloudflare ke node ini.</p>
</div>
@endif
@endsection
