<?php

namespace App\Http\Controllers;

use App\Models\HostingPackage;
use App\Models\ProvisioningLog;
use App\Models\ServerSetting;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicWebsiteController extends Controller
{
    public function landing(): View
    {
        $setting = ServerSetting::current();
        $hostingPackages = HostingPackage::query()
            ->where('type', 'hosting')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.landing', compact('setting', 'hostingPackages'));
    }

    public function hostingPackages(): View
    {
        $setting = ServerSetting::current();
        $packages = HostingPackage::query()
            ->where('type', 'hosting')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.packages-hosting', compact('setting', 'packages'));
    }

    public function vpsPackages(): View|RedirectResponse
    {
        $setting = ServerSetting::current();
        $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));

        if (! $vpsEnabled) {
            return redirect()->route('packages.hosting')
                ->with('info', 'Paket VPS saat ini sedang tidak diaktifkan pada node server.');
        }

        $packages = HostingPackage::query()
            ->where('type', 'vps')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.packages-vps', compact('setting', 'packages'));
    }

    public function help(): View
    {
        $setting = ServerSetting::current();

        return view('public.help', compact('setting'));
    }

    public function submitQuestion(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'question' => ['required', 'string', 'max:2000'],
        ]);

        if ($request->user()) {
            $nextNumber = '#' . str_pad((string) (Ticket::query()->count() + 13), 3, '0', STR_PAD_LEFT);
            $ticket = Ticket::query()->create([
                'ticket_number' => $nextNumber,
                'user_id' => $request->user()->id,
                'category' => 'general',
                'subject' => 'Pertanyaan dari Halaman Bantuan',
                'status' => 'unanswered',
                'last_replied_at' => now(),
            ]);

            TicketMessage::query()->create([
                'ticket_id' => $ticket->id,
                'user_id' => $request->user()->id,
                'message' => $data['question'],
                'is_admin_reply' => false,
            ]);
        } else {
            ProvisioningLog::query()->create([
                'driver' => 'panel',
                'service' => 'cloudcuy panel',
                'level' => 'info',
                'action' => 'public.question',
                'message' => "Pertanyaan publik dari {$data['name']} ({$data['email']}): {$data['question']}",
                'payload' => $data,
                'status' => 'success',
            ]);
        }

        return back()->with('success', 'Pertanyaan berhasil dikirim ke admin. Kami akan membalas via email/panel.');
    }
}
