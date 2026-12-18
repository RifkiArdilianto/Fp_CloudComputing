<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServerServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_stop_and_restore_a_simulated_service(): void
    {
        config(['services.panel.driver' => 'mock']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $page = route('admin.server.index');
        $service = route('admin.server.service', 'mariadb');

        $this->get($page)->assertOk()->assertSee('Stop Service MariaDB Server');

        foreach (['start', 'restart'] as $restore) {
            $this->from($page)->post($service, ['action' => 'stop'])
                ->assertRedirect($page)->assertSessionHas('success');
            $this->get($page)->assertOk()
                ->assertSee('Berhenti')
                ->assertSee('Start Service MariaDB Server')
                ->assertDontSee('Stop Service MariaDB Server')
                ->assertSee('Stop Service OpenLiteSpeed');

            $this->post($service, ['action' => $restore])->assertSessionHas('success');
            $this->get($page)->assertOk()
                ->assertSee('Stop Service MariaDB Server')
                ->assertDontSee('Start Service MariaDB Server');
        }
    }
}
