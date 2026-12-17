@extends('layouts.app')

@section('title', 'Tiket Bantuan — cloudcuy Admin')
@section('page_title', 'Tiket bantuan')

@section('content')
<div class="flex-between mb-3" style="flex-wrap: wrap;">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800;">Tiket bantuan</h1>
        <p class="text-sm text-muted" style="margin: 2px 0 0;">Kelola pertanyaan dan kendala pelanggan.</p>
    </div>
    <div class="flex-center">
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm {{ !$statusFilter ? 'btn-primary' : '' }}">Semua</a>
        <a href="{{ route('admin.tickets.index', ['status' => 'unanswered']) }}" class="btn btn-sm {{ $statusFilter === 'unanswered' ? 'btn-primary' : '' }}">Belum dibalas</a>
        <a href="{{ route('admin.tickets.index', ['status' => 'open']) }}" class="btn btn-sm {{ $statusFilter === 'open' ? 'btn-primary' : '' }}">Dibuka</a>
        <a href="{{ route('admin.tickets.index', ['status' => 'closed']) }}" class="btn btn-sm {{ $statusFilter === 'closed' ? 'btn-primary' : '' }}">Selesai</a>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 1fr 1.3fr; align-items: start;">
    <div class="cc-card">
        <div style="display: grid; gap: 10px;">
            @forelse($tickets as $t)
                <a href="{{ route('admin.tickets.index', ['ticket' => $t->id, 'status' => $statusFilter]) }}"
                   class="cc-card-flat" style="padding: 12px; {{ $activeTicket?->id === $t->id ? 'background: #FEF9C3;' : '' }}">
                    <div class="flex-between">
                        <strong>{{ $t->ticket_number }} {{ $t->user?->name }}</strong>
                        <x-status-badge :color="$t->status === 'closed' ? 'green' : ($t->status === 'unanswered' ? 'red' : 'yellow')">
                            {{ $t->status === 'closed' ? 'Selesai' : ($t->status === 'unanswered' ? 'Belum dibalas' : 'Dibuka') }}
                        </x-status-badge>
                    </div>
                    <div class="text-sm mt-1">{{ $t->subject }}</div>
                    <div class="text-xs text-muted mt-1">{{ $t->last_replied_at?->format('d M, H:i') }}</div>
                </a>
            @empty
                <p class="text-sm text-muted" style="margin: 0;">Belum ada tiket masuk.</p>
            @endforelse
        </div>
    </div>

    <div class="cc-card">
        @if($activeTicket)
            <div class="flex-between mb-3">
                <div>
                    <h3 style="margin: 0;">{{ $activeTicket->ticket_number }} {{ $activeTicket->subject }}</h3>
                    <div class="text-xs text-muted">{{ $activeTicket->user?->name }} ({{ $activeTicket->user?->email }})</div>
                </div>
                @if($activeTicket->status !== 'closed')
                    <form action="{{ route('admin.tickets.close', $activeTicket) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm">Tandai selesai</button>
                    </form>
                @endif
            </div>

            <div style="display: grid; gap: 10px; max-height: 360px; overflow-y: auto;" class="mb-3">
                @foreach($activeTicket->messages as $msg)
                    <div class="cc-card-flat" style="padding: 10px 14px; {{ $msg->is_admin_reply ? 'background: var(--cc-green-soft);' : 'background: #F9FAFB;' }}">
                        <div class="text-xs text-muted mb-1">
                            <strong>{{ $msg->is_admin_reply ? 'Admin' : $msg->user?->name }}</strong> • {{ $msg->created_at?->format('d M, H:i') }}
                        </div>
                        <div class="text-sm">{{ $msg->message }}</div>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('admin.tickets.reply', $activeTicket) }}" method="POST">
                @csrf
                <div class="form-group">
                    <textarea name="message" rows="3" class="form-control" placeholder="Tulis balasan untuk pelanggan..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Kirim balasan</button>
            </form>
        @else
            <p class="text-sm text-muted" style="margin: 0;">Pilih tiket di sebelah kiri untuk melihat percakapan.</p>
        @endif
    </div>
</div>
@endsection
