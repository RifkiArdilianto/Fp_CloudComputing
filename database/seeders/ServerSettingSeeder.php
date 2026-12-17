<?php

namespace Database\Seeders;

use App\Models\ServerSetting;
use Illuminate\Database\Seeder;

class ServerSettingSeeder extends Seeder
{
    public function run(): void
    {
        ServerSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'driver' => config('services.panel.driver', 'mock'),
                'api_url' => config('services.panel.url', 'http://127.0.0.1:8080/api'),
                'feature_vps_enabled' => config('services.panel.features.vps', false),
                'feature_powerdns_enabled' => config('services.panel.features.powerdns', false),
                'node_name' => 'hosting-server',
                'node_ip' => '10.153.204.112',
                'primary_domain' => 'cloudcuy.my.id',
                'nameserver_1' => 'ns1.cloudcuy.my.id',
                'nameserver_2' => 'ns2.cloudcuy.my.id',
                'bank_name' => 'BCA',
                'bank_account_number' => '1234567890',
                'bank_account_holder' => 'cloudcuy Hosting',
                'support_email' => 'admin@cloudcuy.my.id',
                'support_whatsapp' => '6281234567890',
                'invoice_reminder_days' => 7,
                'suspend_grace_days' => 3,
                'send_email_reminders' => true,
                'last_ping_status' => 'mock_ready',
                'last_ping_at' => now(),
            ]
        );
    }
}
