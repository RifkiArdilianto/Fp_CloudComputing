<?php

namespace App\Http\Controllers\Client;

use App\Contracts\ServerManagerInterface;
use App\Http\Controllers\Controller;
use App\Models\FtpAccount;
use App\Models\ServerSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FileFtpController extends Controller
{
    public function index(Request $request, ServerManagerInterface $server): View
    {
        $user = $request->user();
        $setting = ServerSetting::current();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();

        $path = $this->sanitizePath($request->query('path', '/'));
        $filesRes = $server->listFiles($user->username, $path);
        $items = $filesRes['data']['items'] ?? [];

        $editingFile = null;
        if ($editPath = $request->query('edit')) {
            $safeEdit = $this->sanitizePath($editPath);
            $readRes = $server->readFile($user->username, $safeEdit);
            $editingFile = [
                'path' => $safeEdit,
                'content' => $readRes['data']['content'] ?? '',
            ];
        }

        $ftpAccounts = $user->ftpAccounts()->latest()->get();

        return view('client.files.index', compact(
            'user',
            'setting',
            'service',
            'path',
            'items',
            'editingFile',
            'ftpAccounts',
        ));
    }

    public function createDirectory(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'current_path' => ['required', 'string'],
            'folder_name' => ['required', 'string', 'max:80', 'regex:/^[a-zA-Z0-9._-]+$/'],
        ]);

        $target = rtrim($this->sanitizePath($data['current_path']), '/') . '/' . $data['folder_name'];
        $res = $server->createDirectory($request->user()->username, $target);

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function upload(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'current_path' => ['required', 'string'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $path = $this->sanitizePath($data['current_path']);
        $res = $server->uploadFile($request->user()->username, $path, $request->file('file')->getRealPath());

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function saveFile(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'file_path' => ['required', 'string'],
            'content' => ['nullable', 'string'],
        ]);

        $safePath = $this->sanitizePath($data['file_path']);
        $res = $server->writeFile($request->user()->username, $safePath, $data['content'] ?? '');

        return redirect()->route('client.files.index', ['path' => dirname($safePath) === '.' ? '/' : dirname($safePath)])
            ->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function rename(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'old_path' => ['required', 'string'],
            'new_name' => ['required', 'string', 'max:120', 'regex:/^[a-zA-Z0-9._-]+$/'],
        ]);

        $oldPath = $this->sanitizePath($data['old_path']);
        $dir = dirname($oldPath);
        $newPath = ($dir === '/' || $dir === '\\' || $dir === '.' ? '' : $dir) . '/' . $data['new_name'];

        $res = $server->renamePath($request->user()->username, $oldPath, $newPath);

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function deletePath(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $data = $request->validate([
            'target_path' => ['required', 'string'],
        ]);

        $safePath = $this->sanitizePath($data['target_path']);
        $res = $server->deletePath($request->user()->username, $safePath);

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function storeFtp(Request $request, ServerManagerInterface $server): RedirectResponse
    {
        $user = $request->user();
        $service = $user->services()->with('package')->where('type', 'hosting')->first();
        $maxFtp = $service?->package?->max_ftp_accounts ?? 1;

        if ($user->ftpAccounts()->count() >= $maxFtp) {
            return back()->with('error', "Kuota akun FTP paketmu ({$maxFtp}) sudah penuh.");
        }

        $data = $request->validate([
            'ftp_suffix' => ['required', 'string', 'max:30', 'regex:/^[a-zA-Z0-9_]+$/'],
            'home_directory' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $ftpUsername = $user->username . '_' . strtolower($data['ftp_suffix']);
        if (FtpAccount::query()->where('ftp_username', $ftpUsername)->exists()) {
            return back()->with('error', "Username FTP {$ftpUsername} sudah dipakai.");
        }

        $homeDir = $this->sanitizePath($data['home_directory']);
        FtpAccount::query()->create([
            'user_id' => $user->id,
            'client_service_id' => $service?->id,
            'ftp_username' => $ftpUsername,
            'home_directory' => $homeDir,
            'status' => 'active',
        ]);

        $res = $server->manageFtpAccount('create', [
            'ftp_username' => $ftpUsername,
            'home_directory' => "/home/{$user->username}" . ($homeDir === '/' ? '' : $homeDir),
            'password' => Hash::make($data['password']),
        ]);

        return back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function changeFtpPassword(Request $request, FtpAccount $ftpAccount, ServerManagerInterface $server): RedirectResponse
    {
        abort_unless($ftpAccount->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ]);

        $res = $server->manageFtpAccount('change_password', [
            'ftp_username' => $ftpAccount->ftp_username,
            'password' => Hash::make($data['password']),
        ]);

        return back()->with($res['success'] ? 'success' : 'error', "Password FTP {$ftpAccount->ftp_username} diperbarui.");
    }

    private function sanitizePath(string $path): string
    {
        $clean = str_replace(['..', '\\'], ['', '/'], $path);
        $clean = '/' . ltrim($clean, '/');

        return preg_replace('#/+#', '/', $clean) ?: '/';
    }
}
