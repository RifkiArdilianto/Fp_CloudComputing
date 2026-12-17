<?php

namespace App\Http\Controllers\Admin;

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
        $statusFilter = $request->query('status');
        $tickets = Ticket::query()
            ->with(['user', 'messages'])
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->latest('last_replied_at')
            ->get();

        $activeTicket = $request->query('ticket')
            ? $tickets->firstWhere('id', (int) $request->query('ticket'))
            : $tickets->first();

        if ($activeTicket) {
            $activeTicket->load(['user.services', 'messages.user']);
        }

        return view('admin.tickets.index', compact('tickets', 'activeTicket', 'statusFilter'));
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
        ]);

        TicketMessage::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
            'is_admin_reply' => true,
        ]);

        $ticket->update([
            'status' => 'open',
            'last_replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan tiket terkirim.');
    }

    public function close(Ticket $ticket): RedirectResponse
    {
        $ticket->update(['status' => 'closed']);

        return back()->with('success', "Tiket {$ticket->ticket_number} ditandai selesai.");
    }
}
