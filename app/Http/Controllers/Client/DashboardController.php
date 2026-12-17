<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ServerSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $setting = ServerSetting::current();
        $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));

        $hostingService = $user->services()->with('package')->where('type', 'hosting')->first();
        $vpsService = $vpsEnabled ? $user->services()->with('package')->where('type', 'vps')->first() : null;
        $vpsContainer = $vpsEnabled ? $user->vpsContainers()->first() : null;

        $domains = $user->domains()->latest()->get();
        $databasesCount = $user->databases()->count();
        $nextInvoice = $user->invoices()->whereIn('status', ['unpaid', 'overdue'])->orderBy('due_at')->first();

        return view('client.dashboard', compact(
            'user',
            'setting',
            'vpsEnabled',
            'hostingService',
            'vpsService',
            'vpsContainer',
            'domains',
            'databasesCount',
            'nextInvoice',
        ));
    }
}
