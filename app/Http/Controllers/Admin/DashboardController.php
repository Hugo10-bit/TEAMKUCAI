<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventItem;
use App\Models\GameRule;
use App\Models\PartnerTeam;
use App\Models\Seller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'settings' => SiteSetting::allAsMap(),
            'events' => EventItem::query()->orderBy('sort_order')->orderBy('id')->get(),
            'rules' => GameRule::query()->orderBy('game_name')->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => PartnerTeam::query()->orderBy('sort_order')->orderBy('id')->get(),
            'sellers' => Seller::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function updateWorld(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'world_name' => ['required', 'string', 'max:40'],
            'players_online' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'players_auto_random' => ['nullable', 'boolean'],
            'players_min' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'players_max' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'terms_line' => ['nullable', 'string', 'max:255'],
        ]);

        SiteSetting::setValue('world_name', strtoupper(trim($data['world_name'])));
        if (array_key_exists('players_online', $data) && $data['players_online'] !== null) {
            SiteSetting::setValue('players_online', (string) $data['players_online']);
        }
        if ($request->has('players_auto_random_present')) {
            SiteSetting::setValue('players_auto_random', $request->boolean('players_auto_random') ? '1' : '0');
        }
        if (isset($data['players_min'])) {
            SiteSetting::setValue('players_min', (string) $data['players_min']);
        }
        if (isset($data['players_max'])) {
            $min = (int) ($data['players_min'] ?? SiteSetting::getValue('players_min', '10'));
            SiteSetting::setValue('players_max', (string) max($min, (int) $data['players_max']));
        }

        SiteSetting::setValue('is_active', $request->boolean('is_active') ? '1' : '0');
        SiteSetting::setValue('world_updated_at', (string) now()->timestamp);
        \Illuminate\Support\Facades\Cache::forget('teamkucai_live_players');

        if (isset($data['terms_line']) && trim($data['terms_line']) !== '') {
            SiteSetting::setValue('terms_line', trim($data['terms_line']));
        }

        return back()->with('status', 'Live World berhasil diperbarui!');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'brand_prefix' => ['required', 'string', 'max:30'],
            'brand_suffix' => ['required', 'string', 'max:30'],
            'brand_domain' => ['required', 'string', 'max:80'],
            'since_year' => ['required', 'string', 'max:10'],
            'whatsapp_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'youtube_title' => ['nullable', 'string', 'max:120'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'tiktok_handle' => ['nullable', 'string', 'max:60'],
            'wa_group_url' => ['nullable', 'url', 'max:255'],
            'claim_hashtags' => ['nullable', 'string', 'max:160'],
        ]);

        foreach ($data as $key => $value) {
            SiteSetting::setValue($key, $value ?? '');
        }

        return back()->with('status', 'Pengaturan website & sosial media disimpan!');
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_label' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = '/images/event-jackpot-bj.svg';
        if ($request->hasFile('image')) {
            $stored = $request->file('image')->store('events', 'public');
            $imagePath = '/storage/' . $stored;
        } elseif (!empty($data['image_url'])) {
            $imagePath = $data['image_url'];
        }

        EventItem::query()->create([
            'title' => $data['title'],
            'category' => Str::slug($data['category_label'], ''),
            'category_label' => $data['category_label'],
            'image_path' => $imagePath,
            'is_active' => true,
            'sort_order' => (EventItem::query()->max('sort_order') ?? 0) + 1,
        ]);

        return back()->with('status', 'Event baru berhasil ditambahkan!');
    }

    public function destroyEvent(EventItem $event): RedirectResponse
    {
        $event->delete();

        return back()->with('status', 'Event berhasil dihapus!');
    }

    public function storeRule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'game_name' => ['required', 'string', 'max:60'],
            'game_badge' => ['required', 'string', 'max:25'],
            'game_icon' => ['nullable', 'string', 'max:8'],
            'label_en' => ['required', 'string', 'max:120'],
            'label_id' => ['required', 'string', 'max:120'],
            'outcome_en' => ['required', 'string', 'max:60'],
            'outcome_id' => ['required', 'string', 'max:60'],
            'outcome_type' => ['required', 'in:danger,info,pos'],
        ]);

        GameRule::query()->create([
            'game_name' => $data['game_name'],
            'game_badge' => strtoupper($data['game_badge']),
            'game_icon' => $data['game_icon'] ?: '♠',
            'label_en' => $data['label_en'],
            'label_id' => $data['label_id'],
            'outcome_en' => $data['outcome_en'],
            'outcome_id' => $data['outcome_id'],
            'outcome_type' => $data['outcome_type'],
            'sort_order' => (GameRule::query()->max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ]);

        return back()->with('status', 'Aturan permainan baru berhasil ditambahkan!');
    }

    public function destroyRule(GameRule $rule): RedirectResponse
    {
        $rule->delete();

        return back()->with('status', 'Aturan permainan berhasil dihapus!');
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_prefix' => ['required', 'string', 'max:30'],
            'name_suffix' => ['required', 'string', 'max:30'],
            'chip_text' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:255'],
            'world_api_url' => ['nullable', 'url', 'max:255'],
            'fallback_world' => ['nullable', 'string', 'max:40'],
            'theme' => ['required', 'in:wan,sef,sena,htw'],
        ]);

        $defaultLogos = [
            'wan' => '/images/partner-wan.svg',
            'sena' => '/images/partner-sena.svg',
            'htw' => '/images/partner-htw.svg',
            'sef' => '/images/teamkucai-logo.svg',
        ];

        PartnerTeam::query()->create([
            ...$data,
            'logo_path' => $defaultLogos[$data['theme']] ?? '/images/partner-wan.svg',
            'sort_order' => (PartnerTeam::query()->max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ]);

        return back()->with('status', 'Partner team ditambahkan!');
    }

    public function destroyPartner(PartnerTeam $partner): RedirectResponse
    {
        $partner->delete();

        return back()->with('status', 'Partner team dihapus.');
    }

    public function storeSeller(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'domain' => ['required', 'string', 'max:100'],
            'url' => ['required', 'url', 'max:255'],
            'badge_label' => ['required', 'string', 'max:30'],
        ]);

        Seller::query()->create([
            ...$data,
            'domain' => strtoupper($data['domain']),
            'badge_label' => strtoupper($data['badge_label']),
            'logo_path' => '/images/seller-bgl.svg',
            'sort_order' => (Seller::query()->max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ]);

        return back()->with('status', 'Seller baru ditambahkan!');
    }

    public function destroySeller(Seller $seller): RedirectResponse
    {
        $seller->delete();

        return back()->with('status', 'Seller dihapus.');
    }
}
