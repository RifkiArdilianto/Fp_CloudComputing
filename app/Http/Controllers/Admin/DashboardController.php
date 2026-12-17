<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ClientService;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ServerManagerInterface $server): View
    {
        $metricsResponse = $server->getServerMetrics();
        $metrics = $metricsResponse['data'] ?? [];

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

        return view('admin.dashboard', compact(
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
