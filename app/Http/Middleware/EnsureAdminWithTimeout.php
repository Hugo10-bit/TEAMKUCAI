<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminWithTimeout
{
    /**
     * Absolute admin session lifetime in seconds (7 days = 604800s).
     */
    public const TIMEOUT_SECONDS = 604800;

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();
        if (($user->role ?? 'member') !== 'admin') {
            return redirect()->route('home')
                ->with('status', 'Akses ditolak. Dashboard hanya untuk Owner/Admin.');
        }

        $timeout = (int) env('ADMIN_SESSION_TIMEOUT_SECONDS', self::TIMEOUT_SECONDS);
        $now = now()->timestamp;
        $expiresAt = (int) $request->session()->get('admin_expires_at', 0);

        // Initialize once if missing (never reset on subsequent requests)
        if ($expiresAt <= 0) {
            $expiresAt = $now + $timeout;
            $request->session()->put('admin_expires_at', $expiresAt);
        }

        if ($now >= $expiresAt) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Sesi login 7 hari kamu sudah habis. Silakan login kembali.']);
        }

        $response = $next($request);

        // Prevent browser back-button caching after logout
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
