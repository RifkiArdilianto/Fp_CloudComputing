<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        $this->invalidateAuthenticatedSession($request);

        return view('auth.login', [
            'isAdminLogin' => $request->query('as') === 'admin',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        $user = $request->user();

        if ($user && $user->isSuspended()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun Anda sedang ditangguhkan oleh admin. Silakan hubungi tim bantuan.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('client.dashboard'));
    }

    public function showRegister(Request $request): View
    {
        $this->invalidateAuthenticatedSession($request);

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $baseUsername = Str::slug(Str::before($data['email'], '@'), '');
        $username = substr($baseUsername ?: 'user', 0, 20) . rand(10, 99);

        $user = User::query()->create([
            'name' => $data['name'],
            'username' => $username,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => 'client',
            'status' => 'active',
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('client.dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di cloudcuy!');
    }

    public function showForgotPassword(Request $request): View
    {
        $this->invalidateAuthenticatedSession($request);

        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        return back()->with('success', 'Jika email terdaftar, link reset password telah dikirim.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->invalidateAuthenticatedSession($request);

        return redirect()->route('login')->with('info', 'Kamu telah keluar dari panel.');
    }

    private function invalidateAuthenticatedSession(Request $request): void
    {
        if (! Auth::check()) {
            return;
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
