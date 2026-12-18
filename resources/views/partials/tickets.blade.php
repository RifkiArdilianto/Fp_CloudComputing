<div class="cc-table-wrap">
    <table class="cc-table">
        <thead><tr><th>Tiket</th>@if($admin)<th>Pelanggan</th>@endif<th>Judul</th><th>Terakhir</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->ticket_number }}</td>
                    @if($admin)<td>{{ $ticket->user?->name }}</td>@endif
                    <td><a href="{{ request()->fullUrlWithQuery(['ticket'=>$ticket->id]) }}#conversation">{{ $ticket->subject }}</a></td>
                    <td>{{ $ticket->last_replied_at?->locale('id')->translatedFormat('j M, H.i') }}</td>
                    <td><x-ticket-status :ticket="$ticket" /></td>
                </tr>
            @empty
                <tr><td colspan="{{ $admin ? 5 : 4 }}">Belum ada tiket.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
