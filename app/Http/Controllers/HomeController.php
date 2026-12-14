<?php

namespace App\Http\Controllers;

use App\Models\EventItem;
use App\Models\GameRule;
use App\Models\PartnerTeam;
use App\Models\Seller;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allAsMap();
        $settings['players_online'] = (string) SiteSetting::resolvedPlayersCount($settings);

        $brandPrefix = $settings['brand_prefix'] ?? 'TEAM';
        $brandSuffix = $settings['brand_suffix'] ?? 'KUCAI';
        $brandName = $brandPrefix . $brandSuffix;

        $terms = array_values(array_filter(
            explode('|', $settings['terms_line'] ?? 'QQ / CSN MIN 1 DL|BEJE MIN 1 DL|NO MAX|5% TAX')
        ));

        $events = EventItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $eventCategories = $events
            ->pluck('category_label', 'category')
            ->unique();

        $groupedRules = GameRule::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('game_name');

        $partners = PartnerTeam::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $sellers = Seller::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $sellersJson = $sellers->map(fn (Seller $s) => [
            'name' => $s->name,
            'domain' => $s->domain,
            'url' => $s->url,
            'logo' => $s->logo_path ?: '/images/seller-bgl.svg',
        ])->values()->all();

        $frontendConfig = [
            'brandPrefix' => $brandPrefix,
            'brandSuffix' => $brandSuffix,
            'brandDomain' => $settings['brand_domain'] ?? 'TEAMKUCAI.COM',
            'sinceYear' => $settings['since_year'] ?? '2025',
            'tiktokHandle' => $settings['tiktok_handle'] ?? '@teamkucai.official',
            'claimHashtags' => $settings['claim_hashtags'] ?? '#Growtopia #Growtopialive #teamkucai',
            'disclaimerEn' => $settings['footer_disclaimer_en'] ?? '',
            'disclaimerId' => $settings['footer_disclaimer_id'] ?? '',
        ];

        return view('home', compact(
            'settings',
            'brandName',
            'terms',
            'events',
            'eventCategories',
            'groupedRules',
            'partners',
            'sellers',
            'sellersJson',
            'frontendConfig'
        ));
    }
}
