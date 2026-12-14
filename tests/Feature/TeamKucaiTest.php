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

    public function test_homepage_renders_all_teamkucai_sections_and_floating_chat(): void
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
        $response->assertSee('nav-login-btn');
        $response->assertDontSee('CHAT PRIVAT TEAMKUCAI');
        $response->assertDontSee('CHAT PUBLIK');
        $response->assertDontSee('OUR PARTNERS');
        $response->assertDontSee('BGL Store');
        $response->assertDontSee('Youtube Live');
        $response->assertDontSee('ADMIN PANEL');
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

    public function test_secure_admin_login_logout_and_session_timeout(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        // Login with strong admin credentials
        $this->post('/admin/login', [
            'email' => 'owner@teamkucai.com',
            'password' => 'Kucai#Adm92!Secure',
        ])->assertRedirect('/admin');

        $dashboard = $this->get('/admin');
        $dashboard->assertStatus(200)
            ->assertSee('Live World & Players Online', false);
        $this->assertStringContainsString('no-store', (string) $dashboard->headers->get('Cache-Control'));

        // Simulate 7-day absolute session expiry
        $this->withSession(['admin_expires_at' => now()->subSecond()->timestamp])
            ->get('/admin')
            ->assertRedirect('/admin/login');

        // Re-login and verify logout forces fresh login
        $this->post('/admin/login', [
            'email' => 'owner@teamkucai.com',
            'password' => 'Kucai#Adm92!Secure',
        ])->assertRedirect('/admin');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_owner_login_from_chat_redirects_to_admin_and_member_is_restricted(): void
    {
        // Owner logging in from chat drawer gets redirect_url to /admin
        $ownerLogin = $this->postJson('/chat/login', [
            'whatsapp' => 'owner@teamkucai.com',
            'password' => 'Kucai#Adm92!Secure',
        ]);
        $ownerLogin->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'user' => ['is_admin' => true],
                'redirect_url' => route('admin.dashboard'),
            ]);
        $this->post('/admin/logout');

        // Member registers, can chat, has no admin redirect, and cannot access /admin
        $reg = $this->postJson('/chat/register', [
            'whatsapp' => '081234567890',
            'password' => 'member123',
        ]);
        $reg->assertStatus(201)->assertJson([
            'ok' => true,
            'user' => ['is_admin' => false],
        ]);

        // Member can send chat message
        $this->postJson('/chat/messages', [
            'channel' => 'public',
            'body' => 'Halo semuanya!',
        ])->assertStatus(201)->assertJson(['ok' => true]);

        // Member CANNOT access /admin (redirected back to homepage)
        $this->get('/admin')->assertRedirect('/');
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
            'players' => 25,
        ])->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'world' => 'KUCAINEW2',
                'players' => 25,
            ]);

        $this->get('/api/world/name')->assertSee('KUCAINEW2');
    }
}
