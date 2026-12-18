@props(['ticket'])
<x-status-badge :color="$ticket->status === 'closed' ? 'gray' : 'yellow'">
    {{ ['closed'=>'Selesai','unanswered'=>'Belum dibalas','open'=>'Dibuka'][$ticket->status] ?? $ticket->status }}
</x-status-badge>
