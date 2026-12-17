<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeInvoice = $user->invoices()->whereIn('status', ['unpaid', 'overdue', 'pending_verification'])->orderBy('due_at')->first();
        $services = $user->services()->with('package')->get();
        $invoices = $user->invoices()->latest()->get();

        return view('client.invoices.index', compact('activeInvoice', 'services', 'invoices'));
    }

    public function show(Request $request, Invoice $invoice): View
    {
        abort_unless($invoice->user_id === $request->user()->id, 403);
        $invoice->load('order.package', 'service.package', 'user');

        return view('client.invoices.show', compact('invoice'));
    }
}
