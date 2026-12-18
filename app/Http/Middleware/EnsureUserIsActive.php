<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isSuspended()) {
            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda sedang ditangguhkan oleh admin. Silakan hubungi tim bantuan.',
                ], 403);
            }

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah ditangguhkan oleh admin. Silakan hubungi tim bantuan.');
        }

        return $next($request);
    }
}
