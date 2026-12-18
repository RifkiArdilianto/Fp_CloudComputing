<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ClientService;
use App\Models\Domain;
use App\Models\FtpAccount;
use App\Models\HostingPackage;
use App\Models\Invoice;
use App\Models\ServerSetting;
use App\Models\VpsContainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderPackageController extends Controller
{
    public function index(): View
    {
        $pendingInvoices = Invoice::query()
            ->with(['user', 'order.package'])
            ->where('status', 'pending_verification')
            ->latest()
            ->get();

        $invoices = Invoice::query()
            ->with(['user', 'order.package'])
            ->latest()
            ->limit(25)
            ->get();

        $packages = HostingPackage::query()
            ->withCount(['clientServices as active_clients_count' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('sort_order')
            ->get();

        return view('admin.orders-packages.index', compact('pendingInvoices', 'invoices', 'packages'));
    }

    public function approveInvoice(Request $request, Invoice $invoice, ServerManagerInterface $server): RedirectResponse
    {
        $invoice->load('order.package', 'user');

        DB::transaction(function () use ($request, $invoice, $server) {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            $order = $invoice->order;
            if (! $order) {
                if ($invoice->service) {
                    $invoice->service->update([
                        'status' => 'active',
                        'expires_at' => ($invoice->service->expires_at ?? now())->addMonth(),
                    ]);
                }

                return;
            }

            $order->update(['status' => 'approved']);
            $user = $order->user;
            $user->update(['status' => 'active']);
            $package = $order->package;

            $service = ClientService::query()->create([
                'user_id' => $user->id,
                'hosting_package_id' => $package->id,
                'type' => $package->type,
                'label' => $package->name,
                'status' => 'active',
                'billing_cycle_months' => $order->duration_months,
                'expires_at' => now()->addMonths($order->duration_months),
            ]);

            if ($package->type === 'hosting' && $order->target_domain) {
                $docRoot = "/home/{$user->username}/public_html";
                Domain::query()->create([
                    'user_id' => $user->id,
                    'client_service_id' => $service->id,
                    'domain' => $order->target_domain,
                    'is_subdomain' => $order->domain_mode === 'subdomain',
                    'is_primary' => true,
                    'document_root' => $docRoot,
                    'php_version' => $package->default_php_version,
                    'ssl_status' => 'active',
                    'force_https' => true,
                    'status' => 'active',
                ]);

                FtpAccount::query()->create([
                    'user_id' => $user->id,
                    'client_service_id' => $service->id,
                    'ftp_username' => "{$user->username}_utama",
                    'home_directory' => '/',
                    'status' => 'active',
                ]);

                $server->createVhost([
                    'username' => $user->username,
                    'domain' => $order->target_domain,
                    'document_root' => $docRoot,
                    'php_version' => $package->default_php_version,
                ]);
            } elseif ($package->type === 'vps') {
                $ctName = 'ct-' . $user->username . '-' . ($package->ram_mb ?? 256);
                $ip = '10.10.0.' . rand(30, 240);
                VpsContainer::query()->create([
                    'user_id' => $user->id,
                    'client_service_id' => $service->id,
                    'container_name' => $ctName,
                    'hostname' => $order->vps_hostname ?? $user->username,
                    'os_image' => $order->vps_os ?? 'ubuntu-24.04',
                    'ip_address' => $ip,
                    'ram_mb' => $package->ram_mb ?? 256,
                    'disk_gb' => (int) round($package->disk_mb / 1024),
                    'ssh_hostname' => ($order->vps_hostname ?? $user->username) . '.' . (ServerSetting::current()?->primary_domain ?? 'cloudcuy.my.id'),
                    'status' => 'running',
                ]);

                $server->createContainer([
                    'container_name' => $ctName,
                    'os_image' => $order->vps_os ?? 'ubuntu-24.04',
                    'ram_mb' => $package->ram_mb ?? 256,
                    'disk_gb' => (int) round($package->disk_mb / 1024),
                    'ip_address' => $ip,
                ]);
            }
        });

        return back()->with('success', "Pembayaran {$invoice->invoice_number} diterima dan layanan telah diaktifkan.");
    }

    public function rejectInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => 'unpaid']);
        if ($invoice->order) {
            $invoice->order->update([
                'status' => 'rejected',
                'rejection_reason' => $request->input('reason', 'Bukti pembayaran tidak valid.'),
            ]);
        }

        return back()->with('info', "Pembayaran {$invoice->invoice_number} ditolak.");
    }

    public function storePackage(Request $request): RedirectResponse
    {
        $data = $this->validatePackage($request);
        $data['slug'] = Str::slug($data['name']);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['is_popular'] = $request->boolean('is_popular');

        HostingPackage::query()->create($data);

        return redirect()->route('admin.orders-packages.index')->with('success', "Paket {$data['name']} berhasil ditambahkan.");
    }

    public function updatePackage(Request $request, HostingPackage $package): RedirectResponse
    {
        $data = $this->validatePackage($request);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['is_popular'] = $request->boolean('is_popular');

        $package->update($data);

        return redirect()->route('admin.orders-packages.index')->with('success', "Paket {$package->name} berhasil diperbarui.");
    }

    private function validatePackage(Request $request): array
    {
        if ($request->has('disk_gb')) {
            $request->validate(['disk_gb' => ['required', 'numeric', 'min:0.25']]);
            $request->merge(['disk_mb' => (int) round($request->float('disk_gb') * 1024)]);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'type' => ['required', 'in:hosting,vps'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'price_monthly' => ['required', 'integer', 'min:0'],
            'max_websites' => ['required', 'integer', 'min:0'],
            'disk_mb' => ['required', 'integer', 'min:256'],
            'ram_mb' => ['nullable', 'integer', 'min:128'],
            'max_databases' => ['required', 'integer', 'min:0'],
            'max_ftp_accounts' => ['required', 'integer', 'min:0'],
        ]);
    }
}
