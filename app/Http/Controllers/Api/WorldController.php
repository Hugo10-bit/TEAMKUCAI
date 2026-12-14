<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WorldController extends Controller
{
    public function show(): JsonResponse
    {
        $settings = SiteSetting::allAsMap();
        $timestamp = (float) ($settings['world_updated_at'] ?? now()->timestamp);

        return response()->json([
            'world' => strtoupper($settings['world_name'] ?? 'KUCAIGOW1'),
            'players' => SiteSetting::resolvedPlayersCount($settings),
            'is_active' => ($settings['is_active'] ?? '1') === '1',
            'updated_at' => $timestamp,
            'players_updated_at' => $timestamp,
        ])->header('Access-Control-Allow-Origin', '*');
    }

    public function name(): Response
    {
        $world = strtoupper(SiteSetting::getValue('world_name', 'KUCAIGOW1'));

        return response($world, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Access-Control-Allow-Origin' => '*',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $expectedToken = SiteSetting::getValue('world_api_token', 'kucai-live-2026');
        $providedToken = $request->bearerToken()
            ?? $request->header('X-API-Token')
            ?? $request->input('token');

        if (!$expectedToken || !hash_equals((string) $expectedToken, (string) $providedToken)) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized'], 401);
        }

        $data = $request->validate([
            'world' => ['required', 'string', 'max:40'],
            'players' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $world = strtoupper(trim($data['world']));
        $now = (string) now()->timestamp;

        SiteSetting::setValue('world_name', $world);
        SiteSetting::setValue('world_updated_at', $now);

        if (array_key_exists('players', $data) && $data['players'] !== null) {
            SiteSetting::setValue('players_online', (string) $data['players']);
        }
        if (array_key_exists('is_active', $data) && $data['is_active'] !== null) {
            SiteSetting::setValue('is_active', $data['is_active'] ? '1' : '0');
        }

        return response()->json([
            'ok' => true,
            'world' => $world,
            'players' => (int) SiteSetting::getValue('players_online', '0'),
            'is_active' => SiteSetting::getValue('is_active', '1') === '1',
            'updated_at' => (float) $now,
        ]);
    }
}
