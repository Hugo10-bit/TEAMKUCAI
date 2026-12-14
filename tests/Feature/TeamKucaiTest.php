<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamKucaiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_all_teamkucai_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TEAM');
        $response->assertSee('KUCAI');
        $response->assertSee('KUCAIGOW1');
        $response->assertSee('Current Events');
        $response->assertSee('Game Rules');
        $response->assertSee('BEJE CANE');
        $response->assertSee('Hit Cane Different Place');
        $response->assertSee('Max Gems 11');
        $response->assertSee('GRUP WA KUCAI');
        $response->assertSee('@TEAMKUCAI');
        $response->assertDontSee('OUR PARTNERS');
        $response->assertDontSee('BGL Store');
        $response->assertDontSee('Youtube Live');
    }

    public function test_live_world_api_endpoints_return_expected_data(): void
    {
        $json = $this->get('/api/world');
        $json->assertStatus(200)
            ->assertJson([
                'world' => 'KUCAIGOW1',
                'is_active' => true,
            ]);

        $players = $json->json('players');
        $this->assertGreaterThanOrEqual(10, $players);
        $this->assertLessThanOrEqual(30, $players);

        $plain = $this->get('/api/world/name');
        $plain->assertStatus(200)
            ->assertHeader('Access-Control-Allow-Origin', '*');
        $this->assertSame('KUCAIGOW1', trim($plain->getContent()));
    }

    public function test_admin_requires_authentication_and_can_update_live_world(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::query()->where('email', 'admin@teamkucai.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Live World & Players Online', false);

        $this->actingAs($admin)
            ->post('/admin/world', [
                'world_name' => 'kucaigow99',
                'players_online' => 77,
                'players_auto_random_present' => '1',
                'is_active' => '1',
                'terms_line' => 'QQ / CSN MIN 1 DL|BEJE MIN 1 DL|NO MAX|5% TAX',
            ])
            ->assertRedirect();

        $this->get('/api/world')
            ->assertStatus(200)
            ->assertJson([
                'world' => 'KUCAIGOW99',
                'players' => 77,
                'is_active' => true,
            ]);
    }

    public function test_world_webhook_api_updates_world_with_valid_token(): void
    {
        $this->postJson('/api/world/update', [
            'token' => 'wrong-token',
            'world' => 'HACKED',
        ])->assertStatus(401);

        $this->postJson('/api/world/update', [
            'token' => 'kucai-live-2026',
            'world' => 'kucainew2',
            'players' => 91,
        ])->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'world' => 'KUCAINEW2',
                'players' => 91,
            ]);

        $this->get('/api/world/name')->assertSee('KUCAINEW2');
    }
}
