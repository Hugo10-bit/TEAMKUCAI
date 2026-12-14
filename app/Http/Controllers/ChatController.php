<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function status(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['authenticated' => false]);
        }

        return response()->json([
            'authenticated' => true,
            'user' => $this->formatUser($user),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'whatsapp' => ['required', 'string', 'min:9', 'max:24'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'name' => ['nullable', 'string', 'max:40'],
        ]);

        $phone = $this->normalizePhone($data['whatsapp']);
        if (strlen($phone) < 9 || strlen($phone) > 16) {
            return response()->json([
                'ok' => false,
                'message' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890',
            ], 422);
        }

        if (User::query()->where('whatsapp', $phone)->exists()) {
            return response()->json([
                'ok' => false,
                'message' => 'Nomor WhatsApp ini sudah terdaftar. Silakan masuk di tab MASUK.',
            ], 422);
        }

        $displayName = trim((string) ($data['name'] ?? ''));
        if ($displayName === '') {
            $displayName = 'Member ' . substr($phone, -4);
        }

        $user = User::query()->create([
            'name' => $displayName,
            'email' => $phone . '@member.teamkucai.local',
            'whatsapp' => $phone,
            'password' => Hash::make($data['password']),
            'role' => 'member',
        ]);

        Auth::login($user, false);
        $request->session()->regenerate();

        return response()->json([
            'ok' => true,
            'user' => $this->formatUser($user),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'whatsapp' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
        ]);

        $raw = trim($data['whatsapp']);
        $throttleKey = 'chat-login:' . Str::lower($raw) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->json([
                'ok' => false,
                'message' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        $phone = $this->normalizePhone($raw);
        $user = User::query()
            ->where(function ($q) use ($raw, $phone) {
                $q->where('email', Str::lower($raw));
                if (strlen($phone) >= 8) {
                    $q->orWhere('whatsapp', $phone);
                }
            })
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return response()->json([
                'ok' => false,
                'message' => 'Nomor WhatsApp atau kata sandi salah.',
            ], 401);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, false);
        $request->session()->regenerate();
        if ($user->isAdmin()) {
            $timeout = (int) env('ADMIN_SESSION_TIMEOUT_SECONDS', \App\Http\Middleware\EnsureAdminWithTimeout::TIMEOUT_SECONDS);
            $request->session()->put('admin_expires_at', now()->timestamp + $timeout);
            $request->session()->flash('status', 'Login berhasil! Selamat datang di Admin Panel.');
        }

        return response()->json([
            'ok' => true,
            'user' => $this->formatUser($user),
            'redirect_url' => $user->isAdmin() ? route('admin.dashboard') : null,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true]);
    }

    public function messages(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['ok' => false, 'message' => 'Silakan masuk terlebih dahulu.'], 401);
        }

        $channel = $request->query('channel') === 'private' ? 'private' : 'public';

        $query = ChatMessage::query()
            ->with('user:id,name,whatsapp,role')
            ->where('channel', $channel)
            ->orderByDesc('id')
            ->limit(40);

        if ($channel === 'private' && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $messages = $query->get()->reverse()->values()->map(fn (ChatMessage $m) => [
            'id' => $m->id,
            'sender' => $m->user ? ($m->user->isAdmin() ? 'ADMIN TEAMKUCAI' : $m->user->maskedWhatsapp()) : 'Member',
            'is_admin' => $m->user ? $m->user->isAdmin() : false,
            'is_mine' => $m->user_id === $user->id,
            'body' => $m->body,
            'time' => $m->created_at?->format('H:i') ?? '',
        ]);

        return response()->json([
            'ok' => true,
            'channel' => $channel,
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['ok' => false, 'message' => 'Silakan masuk terlebih dahulu.'], 401);
        }

        $data = $request->validate([
            'channel' => ['required', 'in:public,private'],
            'body' => ['required', 'string', 'min:1', 'max:500'],
        ]);

        $msg = ChatMessage::query()->create([
            'user_id' => $user->id,
            'channel' => $data['channel'],
            'body' => trim($data['body']),
        ]);

        return response()->json([
            'ok' => true,
            'message' => [
                'id' => $msg->id,
                'sender' => $user->isAdmin() ? 'ADMIN TEAMKUCAI' : $user->maskedWhatsapp(),
                'is_admin' => $user->isAdmin(),
                'is_mine' => true,
                'body' => $msg->body,
                'time' => $msg->created_at?->format('H:i') ?? '',
            ],
        ], 201);
    }

    private function normalizePhone(string $input): string
    {
        $digits = preg_replace('/\D+/', '', $input) ?? '';
        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'masked_whatsapp' => $user->maskedWhatsapp(),
            'is_admin' => $user->isAdmin(),
        ];
    }
}
