<?php

namespace Database\Seeders;

use App\Models\ClientDatabase;
use App\Models\ClientService;
use App\Models\Domain;
use App\Models\FtpAccount;
use App\Models\HostingPackage;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\ProvisioningLog;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\VpsContainer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@cloudcuy.my.id'],
            [
                'name' => 'Admin cloudcuy',
                'username' => 'admin',
                'role' => 'admin',
                'phone' => '6281234567890',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        $raka = User::query()->updateOrCreate(
            ['email' => 'raka@contoh.id'],
            [
                'name' => 'Raka Pratama',
                'username' => 'raka',
                'role' => 'client',
                'phone' => '6281298765432',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        $fajar = User::query()->updateOrCreate(
            ['email' => 'fajar@contoh.id'],
            [
                'name' => 'Fajar Nugroho',
                'username' => 'fajar',
                'role' => 'client',
                'phone' => '6281311223344',
                'status' => 'pending',
                'password' => Hash::make('password'),
            ]
        );

        $cuyPas = HostingPackage::query()->where('slug', 'cuy-pas')->firstOrFail();
        $box512 = HostingPackage::query()->where('slug', 'box-512')->firstOrFail();

        $hostingService = ClientService::query()->updateOrCreate(
            ['user_id' => $raka->id, 'label' => 'Cuy Pas'],
            [
                'hosting_package_id' => $cuyPas->id,
                'type' => 'hosting',
                'status' => 'active',
                'disk_used_mb' => 1228,
                'bandwidth_used_mb' => 4200,
                'billing_cycle_months' => 1,
                'expires_at' => now()->addDays(12),
            ]
        );

        $vpsService = ClientService::query()->updateOrCreate(
            ['user_id' => $raka->id, 'label' => 'Box 512'],
            [
                'hosting_package_id' => $box512->id,
                'type' => 'vps',
                'status' => 'active',
                'disk_used_mb' => 3481,
                'bandwidth_used_mb' => 12500,
                'billing_cycle_months' => 1,
                'expires_at' => now()->addDays(12),
            ]
        );

        $kopisenja = Domain::query()->updateOrCreate(
            ['domain' => 'kopisenja.my.id'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'is_subdomain' => false,
                'is_primary' => true,
                'document_root' => '/home/raka/kopisenja',
                'php_version' => '8.3',
                'ssl_status' => 'active',
                'force_https' => true,
                'disk_used_mb' => 800,
                'status' => 'active',
            ]
        );

        $rakaSub = Domain::query()->updateOrCreate(
            ['domain' => 'raka.cloudcuy.my.id'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'is_subdomain' => true,
                'is_primary' => false,
                'document_root' => '/home/raka/raka',
                'php_version' => '8.3',
                'ssl_status' => 'active',
                'force_https' => true,
                'disk_used_mb' => 340,
                'status' => 'active',
            ]
        );

        ClientDatabase::query()->updateOrCreate(
            ['db_name' => 'raka_kopi'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'domain_id' => $kopisenja->id,
                'db_user' => 'raka_kopi_u',
                'size_mb' => 48,
                'status' => 'active',
            ]
        );

        ClientDatabase::query()->updateOrCreate(
            ['db_name' => 'raka_porto'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'domain_id' => $rakaSub->id,
                'db_user' => 'raka_porto_u',
                'size_mb' => 12,
                'status' => 'active',
            ]
        );

        FtpAccount::query()->updateOrCreate(
            ['ftp_username' => 'raka_utama'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'home_directory' => '/',
                'status' => 'active',
            ]
        );

        FtpAccount::query()->updateOrCreate(
            ['ftp_username' => 'raka_kopi'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'home_directory' => '/kopisenja',
                'status' => 'active',
            ]
        );

        VpsContainer::query()->updateOrCreate(
            ['container_name' => 'ct-raka-512'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $vpsService->id,
                'hostname' => 'rakavps',
                'os_image' => 'ubuntu-24.04',
                'ip_address' => '10.10.0.21',
                'ram_mb' => 512,
                'ram_used_mb' => 390,
                'disk_gb' => 10,
                'disk_used_mb' => 3481,
                'cpu_percent' => 6,
                'ssh_hostname' => 'rakavps.cloudcuy.my.id',
                'status' => 'running',
                'uptime_seconds' => 1036800,
            ]
        );

        $orderFajar = Order::query()->updateOrCreate(
            ['order_number' => 'ORD-0053'],
            [
                'user_id' => $fajar->id,
                'hosting_package_id' => $cuyPas->id,
                'duration_months' => 1,
                'service_type' => 'hosting',
                'domain_mode' => 'subdomain',
                'target_domain' => 'fajar.cloudcuy.my.id',
                'total_amount' => 20000,
                'status' => 'pending_verification',
            ]
        );

        Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-0053'],
            [
                'user_id' => $fajar->id,
                'order_id' => $orderFajar->id,
                'description' => 'Cuy Pas 1 bulan (fajar.cloudcuy.my.id)',
                'amount' => 20000,
                'status' => 'pending_verification',
                'payment_method' => 'qris',
                'due_at' => now()->addDay(),
            ]
        );

        Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-0052'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'description' => 'Perpanjangan Cuy Pas & Box 512',
                'amount' => 65000,
                'status' => 'unpaid',
                'due_at' => now()->addDays(12),
            ]
        );

        Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-0041'],
            [
                'user_id' => $raka->id,
                'client_service_id' => $hostingService->id,
                'description' => 'Cuy Pas & Box 512 (November)',
                'amount' => 65000,
                'status' => 'paid',
                'payment_method' => 'qris',
                'due_at' => now()->subDays(18),
                'paid_at' => now()->subDays(18),
                'verified_by' => $admin->id,
                'verified_at' => now()->subDays(18),
            ]
        );

        $ticket = Ticket::query()->updateOrCreate(
            ['ticket_number' => '#012'],
            [
                'user_id' => $raka->id,
                'category' => 'website',
                'subject' => 'Website kopisenja lambat',
                'status' => 'open',
                'last_replied_at' => now()->subHours(2),
            ]
        );

        if ($ticket->messages()->count() === 0) {
            TicketMessage::query()->create([
                'ticket_id' => $ticket->id,
                'user_id' => $raka->id,
                'message' => 'Min, kopisenja.my.id kok agak lambat dari tadi pagi ya?',
                'is_admin_reply' => false,
            ]);
            TicketMessage::query()->create([
                'ticket_id' => $ticket->id,
                'user_id' => $admin->id,
                'message' => 'Halo Raka, sudah dicek. Plugin cache nya mati. Boleh kami nyalain lagi?',
                'is_admin_reply' => true,
            ]);
            TicketMessage::query()->create([
                'ticket_id' => $ticket->id,
                'user_id' => $raka->id,
                'message' => 'Boleh min, gas.',
                'is_admin_reply' => false,
            ]);
        }

        if (ProvisioningLog::query()->count() === 0) {
            ProvisioningLog::query()->create([
                'user_id' => $admin->id,
                'driver' => 'mock',
                'service' => 'openlitespeed',
                'level' => 'ok',
                'action' => 'service.boot',
                'message' => 'OpenLiteSpeed v1.8.2 listener started on :80 and :443',
                'status' => 'success',
            ]);
            ProvisioningLog::query()->create([
                'user_id' => $admin->id,
                'driver' => 'mock',
                'service' => 'mariadb',
                'level' => 'ok',
                'action' => 'service.boot',
                'message' => 'MariaDB 10.6 active on 127.0.0.1:3306',
                'status' => 'success',
            ]);
            ProvisioningLog::query()->create([
                'user_id' => $admin->id,
                'driver' => 'mock',
                'service' => 'pure-ftpd',
                'level' => 'ok',
                'action' => 'service.boot',
                'message' => 'Pure-FTPd active (chroot virtual users synced)',
                'status' => 'success',
            ]);
            ProvisioningLog::query()->create([
                'user_id' => $admin->id,
                'driver' => 'mock',
                'service' => 'cloudflared',
                'level' => 'ok',
                'action' => 'tunnel.connect',
                'message' => 'Cloudflare Tunnel connected to SIN edge (*.cloudcuy.my.id -> 10.153.204.112:80)',
                'status' => 'success',
            ]);
        }
    }
}
