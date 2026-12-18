<?php

namespace App\Services\Server;

use App\Contracts\ServerManagerInterface;
use App\Models\ProvisioningLog;
use App\Models\ServerSetting;
use Throwable;

class MockServerManager implements ServerManagerInterface
{
    public function ping(): array
    {
        $setting = ServerSetting::current();

        return $this->ok('Mock Server Agent aktif dan siap digunakan.', [
            'driver' => 'mock',
            'agent_version' => '1.0.0-mock',
            'latency_ms' => 4,
            'node_name' => $setting?->node_name ?? 'hosting-server',
            'node_ip' => $setting?->node_ip ?? '10.153.204.112',
            'capabilities' => [
                'openlitespeed' => true,
                'mariadb' => true,
                'pure_ftpd' => true,
                'cloudflared' => true,
                'file_manager' => true,
                'lxd_vps' => (bool) ($setting?->feature_vps_enabled ?? config('services.panel.features.vps', false)),
                'powerdns' => (bool) ($setting?->feature_powerdns_enabled ?? config('services.panel.features.powerdns', false)),
            ],
        ]);
    }

    public function getServerMetrics(): array
    {
        $setting = ServerSetting::current();

        $metrics = [
            'driver' => 'mock',
            'node_name' => $setting?->node_name ?? 'hosting-server',
            'node_ip' => $setting?->node_ip ?? '10.153.204.112',
            'cpu_percent' => 23,
            'cpu_cores' => 2,
            'ram_used_mb' => 1740,
            'ram_total_mb' => 3072,
            'disk_used_gb' => 14.2,
            'disk_total_gb' => 40.0,
            'uptime' => '12 hari 4 jam',
            'services' => [
                [
                    'key' => 'openlitespeed',
                    'name' => 'OpenLiteSpeed',
                    'subtitle' => 'Web Server (HTTP/HTTPS + LSPHP)',
                    'port' => '80, 443',
                    'ram_mb' => 142,
                    'version' => '1.8.2',
                    'status' => 'running',
                    'detail' => 'Config: /usr/local/lsws/conf/httpd_config.conf • Multi-PHP LSPHP 8.1/8.2/8.3',
                ],
                [
                    'key' => 'mariadb',
                    'name' => 'MariaDB Server',
                    'subtitle' => 'Database Engine (MySQL)',
                    'port' => '3306',
                    'ram_mb' => 248,
                    'version' => '10.6 LTS',
                    'status' => 'running',
                    'detail' => 'Bind: 127.0.0.1:3306',
                ],
                [
                    'key' => 'pure-ftpd',
                    'name' => 'Pure-FTPd',
                    'subtitle' => 'FTP Server (Chroot Virtual Users)',
                    'port' => '21 / 30000-30050',
                    'ram_mb' => 18,
                    'version' => '1.0.50',
                    'status' => 'running',
                    'detail' => 'Auth: PureDB Virtual Users • Chroot Jail: ENABLED',
                ],
                [
                    'key' => 'cloudflared',
                    'name' => 'Cloudflare Tunnel (NAT)',
                    'subtitle' => 'Reverse Tunnel & Auto SSL',
                    'port' => 'Outbound 443',
                    'ram_mb' => 34,
                    'version' => '2026.11.1',
                    'status' => 'running',
                    'detail' => 'Zero-Trust Named Tunnel tanpa IP Publik ISP',
                ],
                [
                    'key' => 'powerdns',
                    'name' => 'PowerDNS (Opsional)',
                    'subtitle' => 'Local Authoritative DNS Server',
                    'port' => '53',
                    'ram_mb' => 0,
                    'version' => '4.9',
                    'status' => ($setting?->feature_powerdns_enabled ?? false) ? 'running' : 'standby',
                    'detail' => 'DNS routing saat ini didelegasikan ke Cloudflare DNS',
                ],
            ],
        ];

        $latestActions = ProvisioningLog::query()
            ->selectRaw('MAX(id)')
            ->where('driver', 'mock')
            ->where('status', 'success')
            ->whereIn('action', ['service.start', 'service.stop', 'service.restart'])
            ->groupBy('service');

        $stopped = ProvisioningLog::query()
            ->whereIn('id', $latestActions)
            ->where('action', 'service.stop')
            ->pluck('service');

        foreach ($metrics['services'] as $index => $service) {
            if ($service['status'] === 'running' && $stopped->containsStrict($service['key'])) {
                $metrics['services'][$index]['status'] = 'stopped';
                $metrics['services'][$index]['ram_mb'] = 0;
                $metrics['ram_used_mb'] -= $service['ram_mb'];
            }
        }

        return $this->ok('Metrik server (mode simulasi) berhasil diambil.', $metrics);
    }

    public function manageService(string $service, string $action): array
    {
        $payload = compact('service', 'action');
        $result = match ($action) {
            'stop' => 'dihentikan',
            'start' => 'dinyalakan',
            'restart' => 'dimulai ulang',
        };
        $message = "Layanan {$service} berhasil {$result} (simulasi).";
        $this->log($service, 'ok', "service.{$action}", $message, $payload);

        return $this->ok($message, $payload);
    }

    public function getClientUsage(string $username): array
    {
        return $this->ok('Data penggunaan klien (simulasi) berhasil diambil.', [
            'username' => $username,
            'disk_used_mb' => 1228,
            'bandwidth_used_mb' => 4200,
        ]);
    }

    public function createVhost(array $payload): array
    {
        $domain = $payload['domain'] ?? 'unknown';
        $this->log('openlitespeed', 'ok', 'vhost.create', "VirtualHost {$domain} dibuat (simulasi).", $payload);

        return $this->ok("VirtualHost {$domain} berhasil dibuat.", $payload, 201);
    }

    public function updateVhost(string $domain, array $payload): array
    {
        $this->log('openlitespeed', 'info', 'vhost.update', "VirtualHost {$domain} diperbarui (simulasi).", array_merge(['domain' => $domain], $payload));

        return $this->ok("Pengaturan {$domain} berhasil diperbarui.", $payload);
    }

    public function suspendVhost(string $domain): array
    {
        $this->log('openlitespeed', 'warn', 'vhost.suspend', "VirtualHost {$domain} ditangguhkan (simulasi).", ['domain' => $domain]);

        return $this->ok("Website {$domain} berhasil ditangguhkan.", ['domain' => $domain]);
    }

    public function unsuspendVhost(string $domain): array
    {
        $this->log('openlitespeed', 'ok', 'vhost.unsuspend', "VirtualHost {$domain} diaktifkan kembali (simulasi).", ['domain' => $domain]);

        return $this->ok("Website {$domain} berhasil diaktifkan kembali.", ['domain' => $domain]);
    }

    public function deleteVhost(string $domain): array
    {
        $this->log('openlitespeed', 'warn', 'vhost.delete', "VirtualHost {$domain} dihapus (simulasi).", ['domain' => $domain]);

        return $this->ok("Website {$domain} berhasil dihapus.", ['domain' => $domain]);
    }

    public function issueSsl(string $domain): array
    {
        $this->log('openlitespeed', 'ok', 'ssl.issue', "SSL Let's Encrypt untuk {$domain} aktif (simulasi).", ['domain' => $domain]);

        return $this->ok("SSL untuk {$domain} berhasil diaktifkan.", ['domain' => $domain, 'ssl_status' => 'active']);
    }

    public function createSystemDatabase(array $payload): array
    {
        $dbName = $payload['db_name'] ?? 'db';
        $this->log('mariadb', 'ok', 'database.create', "Database MariaDB {$dbName} dibuat (simulasi).", $payload);

        return $this->ok("Database {$dbName} berhasil dibuat.", $payload, 201);
    }

    public function deleteSystemDatabase(string $dbName, string $dbUser): array
    {
        $payload = compact('dbName', 'dbUser');
        $this->log('mariadb', 'warn', 'database.delete', "Database MariaDB {$dbName} dihapus (simulasi).", $payload);

        return $this->ok("Database {$dbName} berhasil dihapus.", $payload);
    }

    public function manageFtpAccount(string $action, array $payload): array
    {
        $ftpUser = $payload['ftp_username'] ?? 'ftp_user';
        $this->log('pure-ftpd', 'ok', "ftp.{$action}", "Akun FTP {$ftpUser} ({$action}) diproses (simulasi).", $payload);

        return $this->ok("Akun FTP {$ftpUser} berhasil diproses ({$action}).", $payload);
    }

    public function createContainer(array $payload): array
    {
        $name = $payload['container_name'] ?? 'ct-demo';
        $this->log('lxd', 'ok', 'container.create', "Container LXD {$name} dibuat (simulasi).", $payload);

        return $this->ok("Container {$name} berhasil dibuat.", array_merge($payload, [
            'ip_address' => $payload['ip_address'] ?? '10.10.0.23',
            'status' => 'running',
        ]), 201);
    }

    public function manageContainer(string $containerName, string $action, array $payload = []): array
    {
        $this->log('lxd', 'info', "container.{$action}", "Container LXD {$containerName} di-{$action} (simulasi).", array_merge(['container_name' => $containerName], $payload));

        return $this->ok("Container {$containerName} berhasil di-{$action}.", ['container_name' => $containerName, 'action' => $action]);
    }

    public function getContainerMetrics(string $containerName): array
    {
        return $this->ok('Metrik container (simulasi) berhasil diambil.', [
            'container_name' => $containerName,
            'ram_used_mb' => 390,
            'disk_used_mb' => 3481,
            'cpu_percent' => 6,
            'status' => 'running',
        ]);
    }

    public function listFiles(string $username, string $path = '/'): array
    {
        return $this->ok('Daftar file (simulasi) berhasil diambil.', [
            'path' => $path,
            'items' => [
                ['name' => 'wp-admin', 'type' => 'dir', 'size' => '9 MB', 'modified_at' => '12 Des 2026, 09.14'],
                ['name' => 'wp-content', 'type' => 'dir', 'size' => '724 MB', 'modified_at' => '15 Des 2026, 20.41'],
                ['name' => 'wp-includes', 'type' => 'dir', 'size' => '66 MB', 'modified_at' => '12 Des 2026, 09.14'],
                ['name' => 'index.php', 'type' => 'file', 'size' => '1 KB', 'modified_at' => '12 Des 2026, 09.14'],
                ['name' => 'wp-config.php', 'type' => 'file', 'size' => '3 KB', 'modified_at' => '12 Des 2026, 09.20'],
            ],
        ]);
    }

    public function readFile(string $username, string $path): array
    {
        return $this->ok('Isi file (simulasi) berhasil dibaca.', [
            'path' => $path,
            'content' => "<?php\n// File simulasi: {$path}\necho 'Halo dari cloudcuy!';\n",
        ]);
    }

    public function writeFile(string $username, string $path, string $content): array
    {
        $this->log('file-manager', 'info', 'file.write', "File {$path} milik {$username} disimpan (simulasi).", ['username' => $username, 'path' => $path, 'bytes' => strlen($content)]);

        return $this->ok("File {$path} berhasil disimpan.", ['path' => $path]);
    }

    public function createDirectory(string $username, string $path): array
    {
        $this->log('file-manager', 'info', 'file.mkdir', "Folder {$path} milik {$username} dibuat (simulasi).", ['username' => $username, 'path' => $path]);

        return $this->ok("Folder {$path} berhasil dibuat.", ['path' => $path], 201);
    }

    public function uploadFile(string $username, string $path, string $localFilePath): array
    {
        $this->log('file-manager', 'info', 'file.upload', "File diunggah ke {$path} milik {$username} (simulasi).", ['username' => $username, 'path' => $path]);

        return $this->ok('File berhasil diunggah.', ['path' => $path], 201);
    }

    public function renamePath(string $username, string $oldPath, string $newPath): array
    {
        $this->log('file-manager', 'info', 'file.rename', "Path {$oldPath} diubah ke {$newPath} (simulasi).", compact('username', 'oldPath', 'newPath'));

        return $this->ok('Nama file/folder berhasil diubah.', ['old_path' => $oldPath, 'new_path' => $newPath]);
    }

    public function deletePath(string $username, string $path): array
    {
        $this->log('file-manager', 'warn', 'file.delete', "Path {$path} milik {$username} dihapus (simulasi).", ['username' => $username, 'path' => $path]);

        return $this->ok("{$path} berhasil dihapus.", ['path' => $path]);
    }

    private function ok(string $message, array $data = [], int $statusCode = 200): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'status_code' => $statusCode,
        ];
    }

    private function log(string $service, string $level, string $action, string $message, array $payload = []): void
    {
        try {
            ProvisioningLog::query()->create([
                'user_id' => auth()->id(),
                'driver' => 'mock',
                'service' => $service,
                'level' => $level,
                'action' => $action,
                'message' => $message,
                'payload' => $payload,
                'status' => 'success',
            ]);
        } catch (Throwable) {
            // Skip logging if database is unavailable during isolated tests.
        }
    }
}
