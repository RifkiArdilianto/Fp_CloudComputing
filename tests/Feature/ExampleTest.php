<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\HostingPackageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('Paket belum tersedia.');
    }

    public function test_package_changes_are_reflected_in_the_catalog_and_checkout(): void
    {
        $this->seed(HostingPackageSeeder::class);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Cuy Demo',
            'type' => 'hosting',
            'price_monthly' => 15000,
            'disk_gb' => '1.5',
            'max_websites' => 2,
            'max_databases' => 2,
            'max_ftp_accounts' => 2,
            'is_visible' => '1',
        ])->assertSessionHasNoErrors()->assertRedirectToRoute('admin.orders-packages.index');

        $this->assertDatabaseHas('hosting_packages', ['slug' => 'cuy-demo', 'disk_mb' => 1536]);
        $this->get(route('packages.hosting'))->assertOk()->assertSee('1.5 GB')->assertSee('Cuy Demo');
        $this->get(route('checkout.create', 'cuy-demo'))->assertOk()->assertSee('Rp45.000');
    }
}
