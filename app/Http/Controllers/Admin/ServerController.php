<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\HostingPackage;
use App\Models\ProvisioningLog;
use App\Models\ServerSetting;
use App\Models\User;
use App\Models\VpsContainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServerController extends Controller
{
    public function index(ServerManagerInterface $server): View
    {
        $setting = ServerSetting::current();
        $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));
        $metricsResponse = $server->getServerMetrics();
        $setting?->recordConnectionCheck($metricsResponse['success']);
        $metrics = $metricsResponse['success'] ? $metricsResponse['data'] : [];
        $containers = $vpsEnabled ? VpsContainer::query()->with('user')->latest()->get() : collect();
        $clients = User::query()->where('role', 'client')->orderBy('name')->get();
        $vpsPackages = HostingPackage::query()->where('type', 'vps')->orderBy('sort_order')->get();

        return view('admin.server.index', compact('setting', 'vpsEnabled', 'metrics', 'containers', 'clients', 'vpsPackages'));
    }

    public function manageService(Request $request, string $service, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:start,stop,restart'],
        ]);

        $res = $server->manageService($service, $data['action']);

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function storeContainer(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'hosting_package_id' => ['required', 'exists:hosting_packages,id'],
            'os_image' => ['required', 'in:ubuntu-24.04,debian-12'],
            'ip_address' => ['required', 'ip'],
            'container_name' => ['required', 'string', 'max:60', 'unique:vps_containers,container_name'],
        ]);

        $package = HostingPackage::query()->findOrFail($data['hosting_package_id']);

        $container = VpsContainer::query()->create([
            'user_id' => $data['user_id'],
            'container_name' => strtolower($data['container_name']),
            'hostname' => strtolower($data['container_name']),
            'os_image' => $data['os_image'],
            'ip_address' => $data['ip_address'],
            'ram_mb' => $package->ram_mb ?? 256,
            'disk_gb' => (int) round($package->disk_mb / 1024),
            'ssh_hostname' => strtolower($data['container_name']) . '.' . (ServerSetting::current()?->primary_domain ?? 'cloudcuy.my.id'),
            'status' => 'running',
        ]);

        $res = $server->createContainer([
            'container_name' => $container->container_name,
            'os_image' => $container->os_image,
            'ram_mb' => $container->ram_mb,
            'disk_gb' => $container->disk_gb,
            'ip_address' => $container->ip_address,
        ]);

        return redirect()->route('admin.server.index')->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function manageContainer(Request $request, VpsContainer $container, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:start,stop,restart,reinstall,delete'],
        ]);

        $res = $server->manageContainer($container->container_name, $data['action']);

        if ($res['success']) {
            if ($data['action'] === 'delete') {
                $container->delete();
            } else {
                $container->update([
                    'status' => $data['action'] === 'stop' ? 'stopped' : 'running',
                ]);
            }
        }

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function logs(Request $request): View
    {
        $query = ProvisioningLog::query()->with('user')->latest();

        if ($service = $request->query('service')) {
            $query->where('service', $service);
        }

        if ($level = $request->query('level')) {
            $query->where('level', $level);
        }

        $logs = $query->paginate(30)->withQueryString();
        $consoleLogs = ProvisioningLog::query()->latest()->limit(15)->get();
        $services = ProvisioningLog::query()->select('service')->distinct()->pluck('service');

        return view('admin.server.logs', compact('logs', 'consoleLogs', 'services'));
    }
}
