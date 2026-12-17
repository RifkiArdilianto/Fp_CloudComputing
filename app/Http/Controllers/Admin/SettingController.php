<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ServerSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $setting = ServerSetting::current() ?? new ServerSetting();

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'driver' => ['required', 'in:mock,api'],
            'api_url' => ['nullable', 'url', 'max:255'],
            'api_token' => ['nullable', 'string', 'max:500'],
            'node_name' => ['required', 'string', 'max:80'],
            'node_ip' => ['required', 'string', 'max:45'],
            'primary_domain' => ['required', 'string', 'max:120'],
            'nameserver_1' => ['required', 'string', 'max:120'],
            'nameserver_2' => ['required', 'string', 'max:120'],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account_number' => ['nullable', 'string', 'max:80'],
            'bank_account_holder' => ['nullable', 'string', 'max:120'],
            'support_email' => ['required', 'email', 'max:150'],
            'support_whatsapp' => ['nullable', 'string', 'max:30'],
            'invoice_reminder_days' => ['required', 'integer', 'min:1', 'max:30'],
            'suspend_grace_days' => ['required', 'integer', 'min:1', 'max:30'],
            'qris_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $setting = ServerSetting::query()->firstOrNew(['id' => 1]);
        $setting->fill([
            'driver' => $data['driver'],
            'api_url' => $data['api_url'] ?? null,
            'feature_vps_enabled' => $request->boolean('feature_vps_enabled'),
            'feature_powerdns_enabled' => $request->boolean('feature_powerdns_enabled'),
            'node_name' => $data['node_name'],
            'node_ip' => $data['node_ip'],
            'primary_domain' => $data['primary_domain'],
            'nameserver_1' => $data['nameserver_1'],
            'nameserver_2' => $data['nameserver_2'],
            'bank_name' => $data['bank_name'] ?? null,
            'bank_account_number' => $data['bank_account_number'] ?? null,
            'bank_account_holder' => $data['bank_account_holder'] ?? null,
            'support_email' => $data['support_email'],
            'support_whatsapp' => $data['support_whatsapp'] ?? null,
            'invoice_reminder_days' => $data['invoice_reminder_days'],
            'suspend_grace_days' => $data['suspend_grace_days'],
            'send_email_reminders' => $request->boolean('send_email_reminders'),
        ]);

        if (filled($data['api_token'] ?? null)) {
            $setting->setPlainApiToken($data['api_token']);
        }

        if ($request->hasFile('qris_image')) {
            $setting->qris_image_path = $request->file('qris_image')->store('qris', 'public');
        }

        $setting->save();

        return back()->with('success', 'Pengaturan panel dan koneksi server berhasil disimpan.');
    }

    public function testConnection(ServerManagerInterface $server): RedirectResponse
    {
        $res = $server->ping();

        $setting = ServerSetting::current();
        if ($setting) {
            $setting->update([
                'last_ping_status' => $res['success'] ? 'online' : 'unreachable',
                'last_ping_at' => now(),
            ]);
        }

        return back()
            ->with($res['success'] ? 'success' : 'error', $res['message'])
            ->with('ping_result', $res);
    }
}
