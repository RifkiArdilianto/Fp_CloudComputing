@extends('layouts.app')
@section('title', 'Log server — cloudcuy')
@section('page_title', 'Log server')

@section('content')
<div class="heading"><div><h1>Log server</h1><p>Catatan terbaru dari semua service.</p></div></div>
<a class="back" href="{{ route('admin.server.index') }}">Kembali ke Server</a>
<form class="grid-2 mb-3">
    @foreach(['service'=>['Service',$services],'level'=>['Tingkat',['info','ok','warn','error']]] as $name=>[$title,$values])
        <label><span class="form-label">{{ $title }}</span>
            <select name="{{ $name }}" class="form-control" onchange="this.form.submit()">
                <option value="">Semua {{ strtolower($title) }}</option>
                @foreach($values as $value)<option value="{{ $value }}" @selected(request($name)===$value)>{{ $value }}</option>@endforeach
            </select>
        </label>
    @endforeach
</form>
<div class="cc-table-wrap">
    <table class="cc-table">
        <thead><tr><th>Waktu</th><th>Service</th><th>Tingkat</th><th>Pesan</th></tr></thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->locale('id')->translatedFormat('j M, H.i.s') }}</td>
                    <td>{{ $log->service }}</td>
                    <td><x-status-badge :color="['ok'=>'green','warn'=>'yellow','error'=>'red'][$log->level] ?? 'gray'">{{ $log->level === 'warn' ? 'Peringatan' : ucfirst($log->level) }}</x-status-badge></td>
                    <td>{{ $log->message }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Tidak ada log untuk filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
<details class="mt-4"><summary>Console log</summary>
    <div class="console-box mt-2">
        @foreach($consoleLogs as $log)
            <div>[{{ $log->created_at->format('H:i:s') }}] <strong class="console-{{ $log->level }}">{{ strtoupper($log->level) }}</strong> {{ $log->service }} · {{ $log->message }}</div>
        @endforeach
    </div>
</details>
@endsection
