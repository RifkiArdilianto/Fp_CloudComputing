<?php

namespace Database\Seeders;

use App\Models\HostingPackage;
use Illuminate\Database\Seeder;

class HostingPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Cuy Mini',
                'slug' => 'cuy-mini',
                'type' => 'hosting',
                'tagline' => 'Satu website buat tugas atau portofolio',
                'price_monthly' => 10000,
                'max_websites' => 1,
                'disk_mb' => 1024,
                'ram_mb' => null,
                'cpu_cores' => 1,
                'bandwidth_gb' => 50,
                'max_databases' => 1,
                'max_ftp_accounts' => 1,
                'default_php_version' => '8.3',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Cuy Pas',
                'slug' => 'cuy-pas',
                'type' => 'hosting',
                'tagline' => 'Beberapa website sekaligus',
                'price_monthly' => 20000,
                'max_websites' => 3,
                'disk_mb' => 3072,
                'ram_mb' => null,
                'cpu_cores' => 1,
                'bandwidth_gb' => 150,
                'max_databases' => 3,
                'max_ftp_accounts' => 3,
                'default_php_version' => '8.3',
                'is_popular' => true,
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Cuy Lega',
                'slug' => 'cuy-lega',
                'type' => 'hosting',
                'tagline' => 'Toko online atau web organisasi',
                'price_monthly' => 35000,
                'max_websites' => 5,
                'disk_mb' => 6144,
                'ram_mb' => null,
                'cpu_cores' => 1,
                'bandwidth_gb' => 300,
                'max_databases' => 10,
                'max_ftp_accounts' => 10,
                'default_php_version' => '8.3',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Box 256',
                'slug' => 'box-256',
                'type' => 'vps',
                'tagline' => 'Container LXD ringan untuk eksperimen & bot',
                'price_monthly' => 25000,
                'max_websites' => 0,
                'disk_mb' => 5120,
                'ram_mb' => 256,
                'cpu_cores' => 1,
                'bandwidth_gb' => 200,
                'max_databases' => 0,
                'max_ftp_accounts' => 0,
                'default_php_version' => '8.3',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Box 512',
                'slug' => 'box-512',
                'type' => 'vps',
                'tagline' => 'Container LXD untuk aplikasi web & API',
                'price_monthly' => 45000,
                'max_websites' => 0,
                'disk_mb' => 10240,
                'ram_mb' => 512,
                'cpu_cores' => 1,
                'bandwidth_gb' => 500,
                'max_databases' => 0,
                'max_ftp_accounts' => 0,
                'default_php_version' => '8.3',
                'is_popular' => true,
                'is_visible' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Box 1G',
                'slug' => 'box-1g',
                'type' => 'vps',
                'tagline' => 'Container LXD lega untuk produksi kecil',
                'price_monthly' => 80000,
                'max_websites' => 0,
                'disk_mb' => 15360,
                'ram_mb' => 1024,
                'cpu_cores' => 1,
                'bandwidth_gb' => 1000,
                'max_databases' => 0,
                'max_ftp_accounts' => 0,
                'default_php_version' => '8.3',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($packages as $package) {
            HostingPackage::query()->updateOrCreate(
                ['slug' => $package['slug']],
                $package
            );
        }
    }
}
