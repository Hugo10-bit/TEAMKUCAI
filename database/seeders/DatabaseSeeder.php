<?php

namespace Database\Seeders;

use App\Models\EventItem;
use App\Models\GameRule;
use App\Models\PartnerTeam;
use App\Models\Seller;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->whereIn('email', ['admin@teamkucai.com', 'owner@teamkucai.com'])->delete();

        User::query()->updateOrCreate(
            ['email' => 'gtkucai@gmail.com'],
            [
                'name' => 'Owner TEAMKUCAI',
                'whatsapp' => '083140021959',
                'password' => Hash::make('morgan12'),
                'role' => 'admin',
            ]
        );

        $settings = [
            'brand_prefix' => 'TEAM',
            'brand_suffix' => 'KUCAI',
            'brand_domain' => 'TEAMKUCAI.COM',
            'since_year' => '2025',
            'world_name' => 'KUCAIGOW1',
            'players_online' => '21',
            'players_auto_random' => '1',
            'players_min' => '10',
            'players_max' => '30',
            'world_updated_at' => (string) now()->timestamp,
            'world_api_token' => 'kucai-live-2026',
            'is_active' => '1',
            'terms_line' => 'QQ / CSN MIN 1 DL|BEJE MIN 1 DL|NO MAX|5% TAX',
            'whatsapp_url' => 'https://whatsapp.com/channel/0029Vb8wR1X4NVic8NHHbF1i',
            'youtube_url' => 'https://youtube.com/@teamkucailive',
            'youtube_title' => '24h/24h Real-time Youtube Live',
            'tiktok_url' => 'https://www.tiktok.com/@teamkucai?_r=1&_t=ZS-9CDdgpgSPsz',
            'tiktok_handle' => '@TEAMKUCAI',
            'wa_group_url' => 'https://chat.whatsapp.com/CB4rwGAQBp15iJhCeIqNnq?s=cl&p=a&iam=2',
            'claim_hashtags' => '#Growtopia #Growtopialive #teamkucai',
            'footer_disclaimer_en' => 'Teamkucai is an independent operator. It is not affiliated, endorsed or sponsored by any other video-game publisher. All trademarks and assets referenced are the property of their respective owners.',
            'footer_disclaimer_id' => 'Teamkucai adalah operator independen. Tidak berafiliasi, didukung, atau disponsori oleh penerbit video-game manapun. Semua merek dagang dan aset yang dirujuk adalah milik pemiliknya masing-masing.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if (EventItem::query()->count() === 0) {
            EventItem::query()->insert([
                [
                    'title' => 'Event TEAMKUCAI — 11 Gems Round 3 X2 Your Bet',
                    'category' => 'jackpotbj',
                    'category_label' => 'Jackpot BJ',
                    'image_path' => '/images/event-teamkucai-11gems.jpg',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'BJ Daily Streak Bonus',
                    'category' => 'bj',
                    'category_label' => 'BJ',
                    'image_path' => '/images/event-bj.svg',
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (GameRule::query()->count() === 0) {
            GameRule::query()->insert([
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'Min Bet',
                    'label_id' => 'Taruhan Minimal',
                    'outcome_en' => '1 DL',
                    'outcome_id' => '1 DL',
                    'outcome_type' => 'info',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'World Ban',
                    'label_id' => 'Ban Dunia',
                    'outcome_en' => 'No Reff',
                    'outcome_id' => 'Tidak Ada Refund',
                    'outcome_type' => 'danger',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'DC 3min Already Drop',
                    'label_id' => 'DC 3 Menit Sudah Drop',
                    'outcome_en' => 'Auto Lose',
                    'outcome_id' => 'Otomatis Kalah',
                    'outcome_type' => 'danger',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'Bet Not Same',
                    'label_id' => 'Taruhan Tidak Sama',
                    'outcome_en' => 'No Count',
                    'outcome_id' => 'Tidak Dihitung',
                    'outcome_type' => 'danger',
                    'sort_order' => 4,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'Fake World',
                    'label_id' => 'Dunia Palsu',
                    'outcome_en' => 'No Refund',
                    'outcome_id' => 'Tidak Ada Refund',
                    'outcome_type' => 'danger',
                    'sort_order' => 5,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'Hit Cane Different Place',
                    'label_id' => 'Pukul Cane Tempat Berbeda',
                    'outcome_en' => 'Auto Lose',
                    'outcome_id' => 'Otomatis Kalah',
                    'outcome_type' => 'danger',
                    'sort_order' => 6,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'game_name' => 'BEJE CANE',
                    'game_badge' => 'BEJE',
                    'game_icon' => '♠',
                    'label_en' => 'Max Gems 11',
                    'label_id' => 'Maks Gems 11',
                    'outcome_en' => 'COUNT',
                    'outcome_id' => 'COUNT',
                    'outcome_type' => 'pos',
                    'sort_order' => 7,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (PartnerTeam::query()->count() === 0) {
            PartnerTeam::query()->insert([
                [
                    'name_prefix' => 'TEAM',
                    'name_suffix' => 'WAN',
                    'chip_text' => 'BJ MIN 20DL [2.5% TAX]',
                    'url' => 'https://teamwangt.com',
                    'world_api_url' => 'https://teamwangt.com/api/world/name',
                    'fallback_world' => 'WANGOW1',
                    'theme' => 'wan',
                    'logo_path' => '/images/partner-wan.svg',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name_prefix' => 'Team',
                    'name_suffix' => 'Sena',
                    'chip_text' => 'BJ MIN 1DL [5% TAX]',
                    'url' => 'https://teamsena.com',
                    'world_api_url' => 'https://teamsenagt.com/api/world/name',
                    'fallback_world' => 'SENAGOW1',
                    'theme' => 'sena',
                    'logo_path' => '/images/partner-sena.svg',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name_prefix' => 'TEAM',
                    'name_suffix' => 'HTW',
                    'chip_text' => 'HTW MIN 50WLS [10% TAX]',
                    'url' => 'https://teamhtw.com',
                    'world_api_url' => 'https://teamhtwgt.com/api/world/name',
                    'fallback_world' => 'HTWGOW1',
                    'theme' => 'htw',
                    'logo_path' => '/images/partner-htw.svg',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Seller::query()->count() === 0) {
            Seller::query()->insert([
                [
                    'name' => 'BGL Store',
                    'domain' => 'BGLSTORE.COM',
                    'url' => 'https://bglstore.com',
                    'badge_label' => 'SELLER 1',
                    'logo_path' => '/images/seller-bgl.svg',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Kucai Store',
                    'domain' => 'KUCAISTORE.COM',
                    'url' => 'https://wa.me/6281234567890',
                    'badge_label' => 'SELLER 2',
                    'logo_path' => '/images/seller-kucai.svg',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
