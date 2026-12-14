<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class WorldController extends Controller
{
    public function show(): JsonResponse
    {
        $settings = SiteSetting::allAsMap();
        $timestamp = (float) ($settings['world_updated_at'] ?? now()->timestamp);

        return response()->json([
            'world' => strtoupper($settings['world_name'] ?? 'KUCAIGOW1'),
            'players' => (int) ($settings['players_online'] ?? 0),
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
}
