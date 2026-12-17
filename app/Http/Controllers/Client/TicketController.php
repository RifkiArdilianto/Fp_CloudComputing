<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = $request->user()->tickets()->latest('last_replied_at')->get();
        $activeTicket = $request->query('ticket')
            ? $tickets->firstWhere('id', (int) $request->query('ticket'))
            : $tickets->first();

        if ($activeTicket) {
            $activeTicket->load('messages.user');
        }

        return view('client.tickets.index', compact('tickets', 'activeTicket'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'in:website,billing,vps,general'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $seq = '#' . str_pad((string) (Ticket::query()->max('id') + 13), 3, '0', STR_PAD_LEFT);
        $ticket = Ticket::query()->create([
            'ticket_number' => $seq,
            'user_id' => $request->user()->id,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'status' => 'unanswered',
            'last_replied_at' => now(),
        ]);

        TicketMessage::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
            'is_admin_reply' => false,
        ]);

        return redirect()->route('client.tickets.index', ['ticket' => $ticket->id])
            ->with('success', "Tiket {$seq} berhasil dikirim ke admin.");
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
        ]);

        TicketMessage::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
            'is_admin_reply' => false,
        ]);

        $ticket->update([
            'status' => 'unanswered',
            'last_replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan terkirim.');
    }

    public function close(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        $ticket->update(['status' => 'closed']);

        return back()->with('success', "Tiket {$ticket->ticket_number} ditandai selesai.");
    }
}
