<?php

namespace App\Http\Controllers;

use App\Models\HostingPackage;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\ProvisioningLog;
use App\Models\ServerSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(?HostingPackage $package = null): View|RedirectResponse
    {
        $setting = ServerSetting::current();
        $vpsEnabled = (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false));

        if (! $package) {
            $package = HostingPackage::query()->where('slug', 'cuy-pas')->first()
                ?? HostingPackage::query()->where('type', 'hosting')->firstOrFail();
        }

        if ($package->type === 'vps' && ! $vpsEnabled) {
            return redirect()->route('packages.hosting')
                ->with('info', 'Paket VPS saat ini sedang dinonaktifkan.');
        }

        $packages = HostingPackage::query()
            ->where('is_visible', true)
            ->where('type', $package->type)
            ->orderBy('sort_order')
            ->get();

        return view('public.checkout', compact('package', 'setting', 'packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $package = HostingPackage::query()->findOrFail($request->input('hosting_package_id'));
        $isVps = $package->type === 'vps';

        $rules = [
            'hosting_package_id' => ['required', 'exists:hosting_packages,id'],
            'duration_months' => ['required', 'integer', 'in:1,3,6,12'],
        ];

        if ($isVps) {
            $rules['vps_os'] = ['required', 'string', 'in:ubuntu-24.04,debian-12'];
            $rules['vps_hostname'] = ['required', 'string', 'max:60', 'regex:/^[a-zA-Z0-9-]+$/'];
        } else {
            $rules['domain_mode'] = ['required', 'string', 'in:subdomain,custom_domain'];
            $rules['target_domain'] = ['required', 'string', 'max:120'];
        }

        if (! Auth::check()) {
            $rules['name'] = ['required', 'string', 'max:120'];
            $rules['phone'] = ['required', 'string', 'max:30'];
            $rules['email'] = ['required', 'email', 'max:150', 'unique:users,email'];
            $rules['password'] = ['required', 'string', 'min:8'];
        }

        $validated = $request->validate($rules);

        $setting = ServerSetting::current();
        $primaryDomain = $setting?->primary_domain ?? 'cloudcuy.my.id';

        $targetDomain = null;
        if (! $isVps) {
            $raw = strtolower(trim($validated['target_domain']));
            $targetDomain = $validated['domain_mode'] === 'subdomain'
                ? Str::slug($raw) . '.' . $primaryDomain
                : $raw;
        }

        $invoice = DB::transaction(function () use ($request, $validated, $package, $isVps, $targetDomain, $setting) {
            $user = $request->user();

            if (! $user) {
                $baseUsername = Str::slug(Str::before($validated['email'], '@'), '');
                $username = substr($baseUsername ?: 'user', 0, 20) . rand(10, 99);

                $user = User::query()->create([
                    'name' => $validated['name'],
                    'username' => $username,
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'role' => 'client',
                    'status' => 'pending',
                    'password' => Hash::make($validated['password']),
                ]);

                Auth::login($user);
            }

            $duration = (int) $validated['duration_months'];
            $total = $package->price_monthly * $duration;
            $seq = str_pad((string) (Order::query()->max('id') + 54), 4, '0', STR_PAD_LEFT);

            $order = Order::query()->create([
                'order_number' => 'ORD-' . $seq,
                'user_id' => $user->id,
                'hosting_package_id' => $package->id,
                'duration_months' => $duration,
                'service_type' => $package->type,
                'domain_mode' => $isVps ? 'vps' : $validated['domain_mode'],
                'target_domain' => $targetDomain,
                'vps_os' => $isVps ? $validated['vps_os'] : null,
                'vps_hostname' => $isVps ? strtolower($validated['vps_hostname']) : null,
                'total_amount' => $total,
                'status' => 'pending_payment',
            ]);

            $invoice = Invoice::query()->create([
                'invoice_number' => 'INV-' . $seq,
                'user_id' => $user->id,
                'order_id' => $order->id,
                'description' => "{$package->name} {$duration} bulan (" . ($targetDomain ?? $order->vps_hostname) . ')',
                'amount' => $total,
                'status' => 'unpaid',
                'due_at' => now()->addDay(),
            ]);

            ProvisioningLog::query()->create([
                'user_id' => $user->id,
                'driver' => $setting?->driver ?? 'mock',
                'service' => 'cloudcuy panel',
                'level' => 'info',
                'action' => 'order.created',
                'message' => "Pesanan {$invoice->invoice_number} dibuat untuk {$package->name}",
                'payload' => ['order_number' => $order->order_number, 'amount' => $total],
                'status' => 'success',
            ]);

            return $invoice;
        });

        return redirect()->route('checkout.pay', $invoice->invoice_number);
    }

    public function pay(Invoice $invoice): View
    {
        $setting = ServerSetting::current();
        $invoice->load('order.package', 'user');

        return view('public.payment', compact('invoice', 'setting'));
    }

    public function uploadProof(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:qris,bank_transfer'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $invoice->update([
            'payment_method' => $data['payment_method'],
            'payment_proof_path' => $path,
            'status' => 'pending_verification',
        ]);

        if ($invoice->order) {
            $invoice->order->update(['status' => 'pending_verification']);
        }

        ProvisioningLog::query()->create([
            'user_id' => $invoice->user_id,
            'driver' => ServerSetting::current()?->driver ?? 'mock',
            'service' => 'cloudcuy panel',
            'level' => 'info',
            'action' => 'payment.proof_uploaded',
            'message' => "Bukti bayar {$invoice->invoice_number} diterima melalui {$data['payment_method']}",
            'payload' => ['invoice_number' => $invoice->invoice_number, 'method' => $data['payment_method']],
            'status' => 'success',
        ]);

        return redirect()->route('checkout.status', $invoice->invoice_number)
            ->with('success', 'Bukti bayar berhasil dikirim! Admin sedang memverifikasi.');
    }

    public function status(Invoice $invoice): View
    {
        $invoice->load('order.package', 'user');

        return view('public.order-status', compact('invoice'));
    }
}
