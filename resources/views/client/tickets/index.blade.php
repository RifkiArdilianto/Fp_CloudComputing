@extends('layouts.app')

@section('title', 'Bantuan — cloudcuy User')
@section('page_title', 'Bantuan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Bantuan</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Tanya admin lewat tiket. Balasannya muncul di sini.</p>
    </div>
    <a href="{{ route('help.index') }}" class="btn btn-sm">Baca panduan</a>
</div>

<div class="grid-2" style="grid-template-columns: 1.25fr 1fr; align-items: start;">
    <div class="cc-card">
        @if($activeTicket)
            <div class="flex-between mb-3">
                <h3 style="margin: 0;">{{ $activeTicket->ticket_number }} {{ $activeTicket->subject }}</h3>
                <x-status-badge :color="$activeTicket->status === 'closed' ? 'green' : 'yellow'">
                    {{ $activeTicket->status === 'closed' ? 'Selesai' : 'Dibuka' }}
                </x-status-badge>
            </div>
            <div style="display: grid; gap: 10px; max-height: 320px; overflow-y: auto;" class="mb-3">
                @foreach($activeTicket->messages as $msg)
                    <div class="cc-card-flat" style="padding: 10px 14px; {{ $msg->is_admin_reply ? 'background: var(--cc-green-soft);' : 'background: #F9FAFB;' }}">
                        <div class="text-xs text-muted mb-1">
                            <strong>{{ $msg->is_admin_reply ? 'Admin' : 'Kamu' }}</strong> • {{ $msg->created_at?->format('d M, H:i') }}
                        </div>
                        <div class="text-sm">{{ $msg->message }}</div>
                    </div>
                @endforeach
            </div>
            @if($activeTicket->status !== 'closed')
                <form action="{{ route('client.tickets.reply', $activeTicket) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <textarea name="message" rows="3" class="form-control" placeholder="Tulis balasan..." required></textarea>
                    </div>
                    <div class="flex-center">
                        <button type="submit" class="btn btn-primary btn-sm">Kirim balasan</button>
                </form>
                <form action="{{ route('client.tickets.close', $activeTicket) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm">Tandai selesai</button>
                </form>
                    </div>
            @endif
        @else
            <p class="text-sm text-muted" style="margin: 0;">Belum ada tiket. Buat tiket baru di sebelah kanan jika butuh bantuan.</p>
        @endif
    </div>

    <form action="{{ route('client.tickets.store') }}" method="POST" class="cc-card">
        @csrf
        <h3 style="margin: 0 0 12px;">Tiket baru</h3>
        <div class="form-group">
            <label class="form-label">Soal apa</label>
            <select name="category" class="form-control">
                <option value="website">Website</option>
                <option value="billing">Tagihan &amp; Pembayaran</option>
                <option value="vps">VPS</option>
                <option value="general">Lainnya</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Judul</label>
            <input type="text" name="subject" class="form-control" placeholder="Singkat aja" required>
        </div>
        <div class="form-group">
            <label class="form-label">Ceritain masalahnya</label>
            <textarea name="message" rows="4" class="form-control" placeholder="Kapan mulai dan apa yang muncul" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Kirim tiket</button>
    </form>
</div>

@if($tickets->isNotEmpty())
    <div class="cc-card mt-3">
        <h3 style="margin: 0 0 12px;">Tiket sebelumnya</h3>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $t)
                        <tr>
                            <td><a href="{{ route('client.tickets.index', ['ticket' => $t->id]) }}" style="font-weight: 700; text-decoration: underline;">{{ $t->ticket_number }}</a></td>
                            <td>{{ $t->subject }}</td>
                            <td>{{ $t->created_at?->format('d M Y') }}</td>
                            <td><x-status-badge :color="$t->status === 'closed' ? 'green' : 'yellow'">{{ $t->status === 'closed' ? 'Selesai' : 'Dibuka' }}</x-status-badge></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
