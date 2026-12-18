<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ClientService;
use App\Models\Invoice;
use App\Models\ServerSetting;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ServerManagerInterface $server): View
    {
        $setting = ServerSetting::current();
        $metricsResponse = $server->getServerMetrics();
        $setting?->recordConnectionCheck($metricsResponse['success']);
        $metrics = $metricsResponse['success'] ? $metricsResponse['data'] : [];

        $totalClients = User::query()->where('role', 'client')->count();
        $activeClients = User::query()->where('role', 'client')->where('status', 'active')->count();

        $activeHosting = ClientService::query()->where('type', 'hosting')->where('status', 'active')->count();
        $activeVps = ClientService::query()->where('type', 'vps')->where('status', 'active')->count();

        $paidThisMonth = Invoice::query()
            ->where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $totalBilledThisMonth = Invoice::query()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $pendingProofInvoices = Invoice::query()
            ->with('user')
            ->where('status', 'pending_verification')
            ->latest()
            ->get();

        $unpaidInvoices = Invoice::query()
            ->with('user')
            ->whereIn('status', ['unpaid', 'overdue'])
            ->orderBy('due_at')
            ->limit(5)
            ->get();

        $suspendedServices = ClientService::query()
            ->with('user')
            ->where('status', 'suspended')
            ->limit(5)
            ->get();

        $start = now()->startOfMonth()->subMonths(3);
        $payments = Invoice::query()->where('status', 'paid')
            ->whereBetween('paid_at', [$start, now()])
            ->get(['paid_at', 'amount'])
            ->groupBy(fn (Invoice $invoice) => $invoice->paid_at->format('Y-m'));

        $revenue = collect(range(0, 3))->mapWithKeys(function (int $offset) use ($start, $payments): array {
            $month = $start->copy()->addMonths($offset);

            return [$month->locale('id')->translatedFormat('M') => $payments->get($month->format('Y-m'), collect())->sum('amount')];
        });

        return view('admin.dashboard', compact(
            'revenue',
            'metrics',
            'totalClients',
            'activeClients',
            'activeHosting',
            'activeVps',
            'paidThisMonth',
            'totalBilledThisMonth',
            'pendingProofInvoices',
            'unpaidInvoices',
            'suspendedServices',
        ));
    }
}
