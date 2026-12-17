<?php

namespace App\Http\Controllers\Client;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ServerSetting;
use App\Models\VpsContainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VpsController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $setting = ServerSetting::current();
        $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));

        if (! $vpsEnabled) {
            return redirect()->route('client.dashboard')
                ->with('info', 'Fitur VPS saat ini sedang tidak aktif pada node server.');
        }

        $containers = $request->user()->vpsContainers()->with('service')->latest()->get();

        return view('client.vps.index', compact('containers', 'setting'));
    }

    public function action(Request $request, VpsContainer $container, ServerManagerInterface $server): RedirectResponse
    {
        abort_unless($container->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'action' => ['required', 'in:start,stop,restart,reinstall'],
            'os_image' => ['nullable', 'in:ubuntu-24.04,debian-12'],
        ]);

        $payload = [];
        if ($data['action'] === 'reinstall' && filled($data['os_image'] ?? null)) {
            $payload['os_image'] = $data['os_image'];
        }

        $res = $server->manageContainer($container->container_name, $data['action'], $payload);

        if ($res['success']) {
            $updates = ['status' => $data['action'] === 'stop' ? 'stopped' : 'running'];
            if (isset($payload['os_image'])) {
                $updates['os_image'] = $payload['os_image'];
            }
            $container->update($updates);
        }

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }
}
