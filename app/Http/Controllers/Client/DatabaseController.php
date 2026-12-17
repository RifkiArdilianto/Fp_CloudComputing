<?php

namespace App\Http\Controllers\Client;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\ClientDatabase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DatabaseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();
        $databases = $user->databases()->with('domain')->latest()->get();
        $domains = $user->domains()->get();

        return view('client.databases.index', compact('user', 'service', 'databases', 'domains'));
    }

    public function store(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $user = $request->user();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();
        $maxDb = $service?->package?->max_databases ?? 1;

        if ($user->databases()->count() >= $maxDb) {
            return back()->with('error', "Kuota database paketmu ({$maxDb}) sudah penuh.");
        }

        $data = $request->validate([
            'db_suffix' => ['required', 'string', 'max:30', 'regex:/^[a-zA-Z0-9_]+$/'],
            'user_suffix' => ['required', 'string', 'max:30', 'regex:/^[a-zA-Z0-9_]+$/'],
            'domain_id' => ['nullable', 'exists:domains,id'],
        ]);

        $dbName = $user->username . '_' . strtolower($data['db_suffix']);
        $dbUser = $user->username . '_' . strtolower($data['user_suffix']);

        if (ClientDatabase::query()->where('db_name', $dbName)->exists()) {
            return back()->with('error', "Database {$dbName} sudah ada.");
        }

        $generatedPassword = Str::password(14, symbols: false);

        ClientDatabase::query()->create([
            'user_id' => $user->id,
            'client_service_id' => $service?->id,
            'domain_id' => $data['domain_id'] ?? null,
            'db_name' => $dbName,
            'db_user' => $dbUser,
            'size_mb' => 0,
            'status' => 'active',
        ]);

        $server->createSystemDatabase([
            'db_name' => $dbName,
            'db_user' => $dbUser,
            'db_password' => $generatedPassword,
        ]);

        return back()
            ->with('success', "Database {$dbName} berhasil dibuat.")
            ->with('created_db', [
                'db_name' => $dbName,
                'db_user' => $dbUser,
                'db_password' => $generatedPassword,
            ]);
    }

    public function destroy(Request $request, ClientDatabase $database, ServerManagerInterface $server): RedirectResponse
    {
        abort_unless($database->user_id === $request->user()->id, 403);

        $server->deleteSystemDatabase($database->db_name, $database->db_user);
        $name = $database->db_name;
        $database->delete();

        return back()->with('success', "Database {$name} berhasil dihapus.");
    }
}
