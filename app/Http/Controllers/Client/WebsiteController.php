<?php

namespace App\Http\Controllers\Client;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\ProvisioningLog;
use App\Models\ServerSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $setting = ServerSetting::current();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();
        $domains = $user->domains()->latest()->get();

        return view('client.websites.index', compact('setting', 'service', 'domains'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $setting = ServerSetting::current();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();
        $usedWebsites = $user->domains()->count();

        return view('client.websites.create', compact('setting', 'service', 'usedWebsites'));
    }

    public function store(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $user = $request->user();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();
        $maxWebsites = $service?->package?->max_websites ?? 1;

        if ($user->domains()->count() >= $maxWebsites) {
            return back()->with('error', "Kuota website paketmu ({$maxWebsites}) sudah penuh.");
        }

        $data = $request->validate([
            'domain_mode' => ['required', 'in:subdomain,custom_domain'],
            'domain_input' => ['required', 'string', 'max:120'],
            'document_root' => ['nullable', 'string', 'max:120'],
            'php_version' => ['required', 'in:8.1,8.2,8.3'],
            'install_wordpress' => ['nullable', 'boolean'],
        ]);

        $primaryDomain = ServerSetting::current()?->primary_domain ?? 'cloudcuy.my.id';
        $raw = strtolower(trim($data['domain_input']));
        $domainName = $data['domain_mode'] === 'subdomain'
            ? Str::slug($raw) . '.' . $primaryDomain
            : $raw;

        if (Domain::query()->where('domain', $domainName)->exists()) {
            return back()->withErrors(['domain_input' => 'Domain tersebut sudah terdaftar.'])->withInput();
        }

        $folder = trim($data['document_root'] ?: Str::slug(Str::before($domainName, '.')), '/');
        $docRoot = "/home/{$user->username}/{$folder}";

        $domain = Domain::query()->create([
            'user_id' => $user->id,
            'client_service_id' => $service?->id,
            'domain' => $domainName,
            'is_subdomain' => $data['domain_mode'] === 'subdomain',
            'is_primary' => $user->domains()->count() === 0,
            'document_root' => $docRoot,
            'php_version' => $data['php_version'],
            'ssl_status' => 'active',
            'force_https' => true,
            'status' => 'active',
        ]);

        $server->createVhost([
            'username' => $user->username,
            'domain' => $domain->domain,
            'document_root' => $domain->document_root,
            'php_version' => $domain->php_version,
            'install_wordpress' => $request->boolean('install_wordpress'),
        ]);

        return redirect()->route('client.websites.show', $domain)
            ->with('success', "Website {$domain->domain} berhasil dibuat!");
    }

    public function show(Request $request, Domain $domain): View
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $database = $request->user()->databases()->where('domain_id', $domain->id)->first();
        $ftpAccount = $request->user()->ftpAccounts()->first();

        $domainErrors = ProvisioningLog::query()
            ->where('user_id', $request->user()->id)
            ->where('level', 'error')
            ->where('payload->domain', $domain->domain)
            ->latest()->limit(5)->get();

        return view('client.websites.show', compact('domain', 'database', 'ftpAccount', 'domainErrors'));
    }

    public function update(Request $request, Domain $domain, ServerManagerInterface $server): RedirectResponse
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'php_version' => ['required', 'in:8.1,8.2,8.3'],
            'document_root' => ['required', 'string', 'max:150'],
        ]);

        $domain->update([
            'php_version' => $data['php_version'],
            'document_root' => $data['document_root'],
            'force_https' => $request->boolean('force_https'),
        ]);

        $res = $server->updateVhost($domain->domain, [
            'php_version' => $domain->php_version,
            'document_root' => $domain->document_root,
            'force_https' => $domain->force_https,
        ]);

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function issueSsl(Request $request, Domain $domain, ServerManagerInterface $server): RedirectResponse
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $res = $server->issueSsl($domain->domain);
        if ($res['success']) {
            $domain->update(['ssl_status' => 'active']);
        }

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function destroy(Request $request, Domain $domain, ServerManagerInterface $server): RedirectResponse
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $name = $domain->domain;
        $server->deleteVhost($name);
        $domain->delete();

        return redirect()->route('client.websites.index')
            ->with('success', "Website {$name} berhasil dihapus.");
    }
}
