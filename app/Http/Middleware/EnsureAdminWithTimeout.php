<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminWithTimeout
{
    /**
     * Idle session timeout in seconds (default 15 minutes).
     */
    public const TIMEOUT_SECONDS = 900;

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();
        if (($user->role ?? 'member') !== 'admin') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Akses ditolak. Hanya akun Admin yang dapat masuk.']);
        }

        $timeout = (int) env('ADMIN_SESSION_TIMEOUT_SECONDS', self::TIMEOUT_SECONDS);
        $lastActivity = (int) $request->session()->get('admin_last_activity', 0);
        $now = now()->timestamp;

        if ($lastActivity > 0 && ($now - $lastActivity) > $timeout) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Sesi login kamu habis (timeout). Silakan login kembali.']);
        }

        $request->session()->put('admin_last_activity', $now);

        $response = $next($request);

        // Prevent browser back-button caching after logout
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
