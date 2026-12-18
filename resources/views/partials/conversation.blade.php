@if($activeTicket)
    <article class="cc-card stack" id="conversation">
        <div class="flex-between">
            <h3>{{ $activeTicket->ticket_number }} {{ $activeTicket->subject }}</h3>
            <x-ticket-status :ticket="$activeTicket" />
        </div>
        <div class="chat stack">
            @foreach($activeTicket->messages as $message)
                <article @class(['mine'=>$message->is_admin_reply === $admin])>
                    <strong>{{ $message->is_admin_reply ? 'Admin' : $message->user?->name }}, {{ $message->created_at->locale('id')->translatedFormat('j M, H.i') }}</strong>
                    <p>{{ $message->message }}</p>
                </article>
            @endforeach
        </div>
        @if($activeTicket->status !== 'closed')
            <form method="POST" action="{{ route($prefix.'.tickets.reply',$activeTicket) }}">
                @csrf
                <label class="form-group"><span class="form-label">Balasan</span><textarea class="form-control" name="message" placeholder="Tulis balasan" required rows="4" maxlength="3000"></textarea></label>
                <div class="flex-center">
                    <button class="btn btn-primary">Kirim balasan</button>
                    <button class="btn" form="close-ticket">Tandai selesai</button>
                </div>
            </form>
            <form id="close-ticket" hidden method="POST" action="{{ route($prefix.'.tickets.close',$activeTicket) }}">@csrf</form>
        @endif
    </article>
@else
    <p class="cc-card">Belum ada tiket yang dipilih.</p>
@endif
