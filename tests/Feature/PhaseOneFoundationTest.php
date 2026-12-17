<?php

namespace Tests\Feature;

use App\Contracts\ServerManagerInterface;
use App\Models\HostingPackage;
use App\Models\ProvisioningLog;
use App\Models\ServerSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseOneFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeders_and_mock_server_adapter_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@cloudcuy.my.id',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'raka@contoh.id',
            'role' => 'client',
        ]);

        $this->assertSame(6, HostingPackage::query()->count());
        $this->assertNotNull(ServerSetting::current());

        $server = app(ServerManagerInterface::class);
        $ping = $server->ping();

        $this->assertTrue($ping['success']);
        $this->assertSame('mock', $ping['data']['driver']);

        $vhost = $server->createVhost([
            'domain' => 'tes.cloudcuy.my.id',
            'username' => 'raka',
            'php_version' => '8.3',
        ]);

        $this->assertTrue($vhost['success']);
        $this->assertDatabaseHas('provisioning_logs', [
            'action' => 'vhost.create',
            'driver' => 'mock',
        ]);

        $files = $server->listFiles('raka', '/');
        $this->assertTrue($files['success']);
        $this->assertNotEmpty($files['data']['items']);
    }
}
