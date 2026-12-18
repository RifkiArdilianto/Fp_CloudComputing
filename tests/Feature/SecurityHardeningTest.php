<?php

namespace Tests\Feature;

use App\Models\HostingPackage;
use App\Models\User;
use App\Services\Server\RemoteApiServerManager;
use Database\Seeders\HostingPackageSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('login');
    }

    public function test_session_configuration_enforces_hardening_defaults(): void
    {
        $sessionConfig = require config_path('session.php');

        $this->assertTrue((bool) $sessionConfig['http_only']);
        $this->assertSame('lax', $sessionConfig['same_site']);
        $this->assertTrue((bool) config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
    }

    public function test_global_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy');
        $response->assertHeader('Content-Security-Policy');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
    }

    public function test_suspended_user_is_automatically_logged_out_on_next_request(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'active',
        ]);

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk();

        $client->update(['status' => 'suspended']);

        $response = $this->actingAs($client->fresh())
            ->get(route('client.dashboard'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'suspended',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('login.post'), [
            'email' => $client->email,
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_pending_user_remains_authenticated_for_checkout_flow(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'pending',
        ]);

        $this->actingAs($client)
            ->get('/')
            ->assertOk();

        $this->assertAuthenticatedAs($client);
    }

    public function test_login_route_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), [
                'email' => 'rate-limit@example.com',
                'password' => 'wrong-password',
            ])->assertStatus(302);
        }

        $this->post(route('login.post'), [
            'email' => 'rate-limit@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_register_route_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('register.post'), [
                'name' => '',
            ])->assertStatus(302);
        }

        $this->post(route('register.post'), [
            'name' => '',
        ])->assertStatus(429);
    }

    public function test_forgot_password_route_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('password.email'), [
                'email' => 'forgot@example.com',
            ])->assertStatus(302);
        }

        $this->post(route('password.email'), [
            'email' => 'forgot@example.com',
        ])->assertStatus(429);
    }

    public function test_help_submission_route_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('help.submit'), [
                'name' => 'Budi',
                'email' => 'budi@example.com',
                'question' => 'Pertanyaan uji coba rate limit.',
            ])->assertStatus(302);
        }

        $this->post(route('help.submit'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'question' => 'Pertanyaan keenam.',
        ])->assertStatus(429);
    }

    public function test_checkout_submission_route_is_rate_limited(): void
    {
        $this->seed(HostingPackageSeeder::class);
        $package = HostingPackage::query()->where('type', 'hosting')->firstOrFail();

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('checkout.store'), [
                'hosting_package_id' => $package->id,
                'duration_months' => 99,
            ])->assertStatus(302);
        }

        $this->post(route('checkout.store'), [
            'hosting_package_id' => $package->id,
            'duration_months' => 99,
        ])->assertStatus(429);
    }

    public function test_admin_settings_requires_https_api_url_in_production_api_mode(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $basePayload = [
                'driver' => 'api',
                'node_name' => 'hosting-server',
                'node_ip' => '10.153.204.112',
                'primary_domain' => 'cloudcuy.my.id',
                'nameserver_1' => 'ns1.cloudcuy.my.id',
                'nameserver_2' => 'ns2.cloudcuy.my.id',
                'support_email' => 'admin@cloudcuy.my.id',
                'invoice_reminder_days' => 7,
                'suspend_grace_days' => 3,
            ];

            $this->withoutMiddleware(PreventRequestForgery::class)
                ->actingAs($admin)
                ->put(route('admin.settings.update'), array_merge($basePayload, [
                    'api_url' => 'http://agent.cloudcuy.my.id/api',
                ]))
                ->assertRedirect()
                ->assertSessionHasErrors('api_url');

            $this->withoutMiddleware(PreventRequestForgery::class)
                ->actingAs($admin)
                ->put(route('admin.settings.update'), array_merge($basePayload, [
                    'api_url' => '',
                ]))
                ->assertRedirect()
                ->assertSessionHasErrors('api_url');

            $this->withoutMiddleware(PreventRequestForgery::class)
                ->actingAs($admin)
                ->put(route('admin.settings.update'), array_merge($basePayload, [
                    'api_url' => 'https://agent.cloudcuy.my.id/api',
                ]))
                ->assertSessionHasNoErrors()
                ->assertRedirect();
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_remote_api_server_manager_blocks_http_url_in_production(): void
    {
        Http::fake([
            'https://agent.cloudcuy.my.id/api/health' => Http::response([
                'success' => true,
                'message' => 'Agent online',
                'data' => ['driver' => 'api'],
            ], 200),
        ]);

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $insecureManager = new RemoteApiServerManager('http://agent.cloudcuy.my.id/api', 'secret-token');
            $failedPing = $insecureManager->ping();

            $this->assertFalse($failedPing['success']);
            $this->assertSame(422, $failedPing['status_code']);
            $this->assertStringContainsString('HTTPS', $failedPing['message']);
            Http::assertNothingSent();

            $secureManager = new RemoteApiServerManager('https://agent.cloudcuy.my.id/api', 'secret-token');
            $okPing = $secureManager->ping();

            $this->assertTrue($okPing['success']);
            $this->assertSame(200, $okPing['status_code']);
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_authenticated_and_auth_pages_send_no_store_cache_headers(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'active',
        ]);

        foreach ([route('login'), route('register'), route('password.request')] as $url) {
            $response = $this->get($url)->assertOk();
            $cacheControl = (string) $response->headers->get('Cache-Control');

            $this->assertStringContainsString('no-store', $cacheControl);
            $this->assertStringContainsString('no-cache', $cacheControl);
            $this->assertStringContainsString('must-revalidate', $cacheControl);
            $response->assertHeader('Pragma', 'no-cache');
            $response->assertHeader('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
        }

        $dashboardResponse = $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk();

        $dashboardCache = (string) $dashboardResponse->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $dashboardCache);
        $this->assertStringContainsString('no-cache', $dashboardCache);
        $this->assertStringContainsString('must-revalidate', $dashboardCache);
        $dashboardResponse->assertHeader('Pragma', 'no-cache');
    }

    public function test_going_back_to_login_after_login_invalidates_session_and_blocks_forward(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.post'), [
            'email' => $client->email,
            'password' => 'password123',
        ])->assertRedirect(route('client.dashboard'));

        $this->assertAuthenticatedAs($client);
        $this->get(route('client.dashboard'))->assertOk();

        // Simulate browser Back to /login
        $this->get(route('login'))->assertOk();
        $this->assertGuest();

        // Simulate browser Forward to /client/dashboard
        $this->get(route('client.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_going_back_to_admin_login_invalidates_admin_session(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('adminpass123'),
        ]);

        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'adminpass123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();

        // Simulate browser Back to /login?as=admin
        $this->get(route('login', ['as' => 'admin']))->assertOk();
        $this->assertGuest();

        // Simulate browser Forward to /admin/dashboard
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_logout_prevents_accessing_dashboard_again_on_back_navigation(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.post'), [
            'email' => $client->email,
            'password' => 'password123',
        ])->assertRedirect(route('client.dashboard'));

        $this->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('info', 'Kamu telah keluar dari panel.');

        $this->assertGuest();
        $this->get(route('login'))->assertOk()->assertSee('Kamu telah keluar dari panel.');
        $this->get(route('client.dashboard'))->assertRedirect(route('login'));
    }

    public function test_going_back_to_register_invalidates_authenticated_session(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'active',
        ]);

        $this->actingAs($client)->get(route('client.dashboard'))->assertOk();

        $this->get(route('register'))->assertOk();
        $this->assertGuest();
        $this->get(route('client.dashboard'))->assertRedirect(route('login'));
    }
}
