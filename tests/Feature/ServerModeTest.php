<?php

namespace Tests\Feature;

use App\Models\ServerSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServerModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_reflects_the_last_connection_check_for_the_saved_server(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://server.test/api/health' => Http::response(['success' => true]),
            'https://server.test/api/metrics' => Http::sequence()
                ->pushStatus(503)
                ->push(['success' => true, 'data' => ['cpu_percent' => 10]]),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $settings = route('admin.settings.index');
        $ping = route('admin.settings.test-connection');
        $setting = ServerSetting::query()->create(['driver' => 'mock'])->refresh();
        $this->post($ping)->assertSessionHas('success');
        $this->get($settings)->assertOk()
            ->assertSee('<span class="server-mode server-mode-mock" role="status"', false)
            ->assertSeeText('MOCK MODE')
            ->assertDontSee('pengaturan#koneksi-server');
        Http::assertNothingSent();

        $payload = $setting->only([
            'node_name', 'node_ip', 'primary_domain', 'nameserver_1', 'nameserver_2',
            'support_email', 'invoice_reminder_days', 'suspend_grace_days',
        ]) + ['driver' => 'api', 'api_url' => 'https://server.test/api'];
        $this->put(route('admin.settings.update'), $payload)->assertSessionHasNoErrors();
        $this->get($settings)->assertOk()->assertSee('BELUM DIUJI');
        $this->post($ping)->assertSessionHas('success');
        $this->get($settings)->assertOk()->assertSee('server-mode-live')->assertSeeText('LIVE');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('TERPUTUS');
        $this->get(route('admin.server.index'))->assertOk()->assertSee('server-mode-live')->assertSeeText('LIVE');

        $payload['api_url'] = 'https://other.test/api';
        $this->put(route('admin.settings.update'), $payload)->assertSessionHasNoErrors();
        $this->get($settings)->assertOk()->assertSee('BELUM DIUJI');
        $this->assertNull($setting->refresh()->last_ping_at);
    }

    public function test_a_login_page_instead_of_agent_json_does_not_show_a_live_connection(): void
    {
        Http::fake(['*' => Http::response('<html>Login</html>')]);
        ServerSetting::query()->create(['driver' => 'api', 'api_url' => 'https://server.test/api']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post(route('admin.settings.test-connection'))->assertSessionHas('error');
        $this->get(route('admin.settings.index'))->assertOk()->assertSee('TERPUTUS');
    }
}
