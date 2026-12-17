<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ClientService;
use App\Models\Domain;
use App\Models\FtpAccount;
use App\Models\HostingPackage;
use App\Models\ServerSetting;
use App\Models\User;
use App\Models\VpsContainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->where('role', 'client')
            ->with(['services.package']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($packageId = $request->query('package_id')) {
            $query->whereHas('services', fn ($q) => $q->where('hosting_package_id', $packageId));
        }

        $clients = $query->latest()->paginate(15)->withQueryString();
        $packages = HostingPackage::query()->orderBy('sort_order')->get();

        return view('admin.clients.index', compact('clients', 'packages'));
    }

    public function store(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'hosting_package_id' => ['required', 'exists:hosting_packages,id'],
            'target_domain' => ['required', 'string', 'max:120'],
        ]);

        $package = HostingPackage::query()->findOrFail($data['hosting_package_id']);
        $baseUsername = Str::slug(Str::before($data['email'], '@'), '');
        $username = substr($baseUsername ?: 'user', 0, 18) . rand(10, 99);

        $user = DB::transaction(function () use ($data, $package, $username) {
            $user = User::query()->create([
                'name' => $data['name'],
                'username' => $username,
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => 'client',
                'status' => 'active',
                'password' => Hash::make($data['password']),
            ]);

            $service = ClientService::query()->create([
                'user_id' => $user->id,
                'hosting_package_id' => $package->id,
                'type' => $package->type,
                'label' => $package->name,
                'status' => 'active',
                'billing_cycle_months' => 1,
                'expires_at' => now()->addMonth(),
            ]);

            if ($package->type === 'hosting') {
                $domainName = strtolower(trim($data['target_domain']));
                if (! str_contains($domainName, '.')) {
                    $primary = ServerSetting::current()?->primary_domain ?? 'cloudcuy.my.id';
                    $domainName .= '.' . $primary;
                }

                Domain::query()->create([
                    'user_id' => $user->id,
                    'client_service_id' => $service->id,
                    'domain' => $domainName,
                    'is_subdomain' => str_ends_with($domainName, ServerSetting::current()?->primary_domain ?? 'cloudcuy.my.id'),
                    'is_primary' => true,
                    'document_root' => "/home/{$username}/public_html",
                    'php_version' => $package->default_php_version,
                    'ssl_status' => 'active',
                    'force_https' => true,
                    'status' => 'active',
                ]);

                FtpAccount::query()->create([
                    'user_id' => $user->id,
                    'client_service_id' => $service->id,
                    'ftp_username' => "{$username}_utama",
                    'home_directory' => '/',
                    'status' => 'active',
                ]);
            } else {
                $ctName = 'ct-' . $username . '-' . ($package->ram_mb ?? 256);
                VpsContainer::query()->create([
                    'user_id' => $user->id,
                    'client_service_id' => $service->id,
                    'container_name' => $ctName,
                    'hostname' => Str::slug($data['target_domain']),
                    'os_image' => 'ubuntu-24.04',
                    'ip_address' => '10.10.0.' . rand(30, 240),
                    'ram_mb' => $package->ram_mb ?? 256,
                    'disk_gb' => (int) round($package->disk_mb / 1024),
                    'ssh_hostname' => Str::slug($data['target_domain']) . '.cloudcuy.my.id',
                    'status' => 'running',
                ]);
            }

            return $user;
        });

        if ($package->type === 'hosting') {
            $domain = $user->domains()->first();
            if ($domain) {
                $server->createVhost([
                    'username' => $user->username,
                    'domain' => $domain->domain,
                    'document_root' => $domain->document_root,
                    'php_version' => $domain->php_version,
                ]);
            }
        } else {
            $ct = $user->vpsContainers()->first();
            if ($ct) {
                $server->createContainer([
                    'container_name' => $ct->container_name,
                    'os_image' => $ct->os_image,
                    'ram_mb' => $ct->ram_mb,
                    'disk_gb' => $ct->disk_gb,
                    'ip_address' => $ct->ip_address,
                ]);
            }
        }

        return redirect()->route('admin.clients.show', $user)
            ->with('success', "Pelanggan {$user->name} berhasil ditambahkan dan diprovisioning.");
    }

    public function show(User $client): View
    {
        abort_unless($client->isClient(), 404);

        $client->load(['services.package', 'domains', 'vpsContainers', 'invoices' => fn ($q) => $q->latest()]);
        $packages = HostingPackage::query()->orderBy('sort_order')->get();

        return view('admin.clients.show', compact('client', 'packages'));
    }

    public function updatePackage(Request $request, User $client): RedirectResponse
    {
        $data = $request->validate([
            'hosting_package_id' => ['required', 'exists:hosting_packages,id'],
        ]);

        $package = HostingPackage::query()->findOrFail($data['hosting_package_id']);
        $service = $client->services()->where('type', $package->type)->first();

        if ($service) {
            $service->update([
                'hosting_package_id' => $package->id,
                'label' => $package->name,
            ]);
        }

        return back()->with('success', "Paket pelanggan diubah menjadi {$package->name}.");
    }

    public function toggleSuspend(User $client, ServerManagerInterface $server): RedirectResponse
    {
        $suspending = $client->status !== 'suspended';
        $newStatus = $suspending ? 'suspended' : 'active';

        $client->update(['status' => $newStatus]);
        $client->services()->update([
            'status' => $newStatus,
            'suspended_at' => $suspending ? now() : null,
        ]);

        foreach ($client->domains as $domain) {
            $domain->update(['status' => $newStatus]);
            $suspending ? $server->suspendVhost($domain->domain) : $server->unsuspendVhost($domain->domain);
        }

        $msg = $suspending ? "Pelanggan {$client->name} ditangguhkan." : "Pelanggan {$client->name} diaktifkan kembali.";

        return back()->with('success', $msg);
    }

    public function resetPassword(User $client): RedirectResponse
    {
        $newPass = Str::random(10);
        $client->update(['password' => Hash::make($newPass)]);

        return back()->with('success', "Password baru untuk {$client->email}: {$newPass}");
    }

    public function destroy(User $client, ServerManagerInterface $server): RedirectResponse
    {
        foreach ($client->domains as $domain) {
            $server->deleteVhost($domain->domain);
        }

        $name = $client->name;
        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', "Pelanggan {$name} dan seluruh layanannya telah dihapus.");
    }
}
