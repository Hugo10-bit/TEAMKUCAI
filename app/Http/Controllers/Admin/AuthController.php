<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'admin-login:' . Str::lower(trim($data['email'])) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        $login = trim($data['email']);
        $normalizedPhone = preg_replace('/\D+/', '', $login);

        $user = User::query()
            ->where('role', 'admin')
            ->where(function ($q) use ($login, $normalizedPhone) {
                $q->where('email', Str::lower($login));
                if (strlen($normalizedPhone) >= 8) {
                    $q->orWhere('whatsapp', $normalizedPhone);
                }
            })
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'email' => 'Email / WhatsApp atau kata sandi admin salah.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);

        // Never use remember-me cookie for admin; require fresh login after logout/7-day expiry
        Auth::login($user, false);
        $request->session()->regenerate();
        $timeout = (int) env('ADMIN_SESSION_TIMEOUT_SECONDS', \App\Http\Middleware\EnsureAdminWithTimeout::TIMEOUT_SECONDS);
        $request->session()->put('admin_expires_at', now()->timestamp + $timeout);

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('status', 'Login berhasil! Selamat datang di Admin Panel.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Logout berhasil! Silakan login kembali untuk mengakses Admin Panel.');
    }
}
