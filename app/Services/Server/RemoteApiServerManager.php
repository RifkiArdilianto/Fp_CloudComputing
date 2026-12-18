<?php

namespace App\Services\Server;

use App\Contracts\ServerManagerInterface;
use App\Models\ProvisioningLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Throwable;

class RemoteApiServerManager implements ServerManagerInterface
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
    ) {}

    public function ping(): array
    {
        return $this->request('get', '/health', [], 10, 'cloudcuy agent', 'agent.ping');
    }

    public function getServerMetrics(): array
    {
        return $this->request('get', '/metrics', [], 10, 'cloudcuy agent', 'agent.metrics');
    }

    public function manageService(string $service, string $action): array
    {
        return $this->request('post', "/services/{$service}/{$action}", [], 30, $service, "service.{$action}");
    }

    public function getClientUsage(string $username): array
    {
        return $this->request('get', "/clients/{$username}/usage", [], 10, 'cloudcuy agent', 'client.usage');
    }

    public function createVhost(array $payload): array
    {
        return $this->request('post', '/vhosts', $payload, 60, 'openlitespeed', 'vhost.create');
    }

    public function updateVhost(string $domain, array $payload): array
    {
        return $this->request('patch', "/vhosts/{$domain}", $payload, 30, 'openlitespeed', 'vhost.update');
    }

    public function suspendVhost(string $domain): array
    {
        return $this->request('post', "/vhosts/{$domain}/suspend", [], 30, 'openlitespeed', 'vhost.suspend');
    }

    public function unsuspendVhost(string $domain): array
    {
        return $this->request('post', "/vhosts/{$domain}/unsuspend", [], 30, 'openlitespeed', 'vhost.unsuspend');
    }

    public function deleteVhost(string $domain): array
    {
        return $this->request('delete', "/vhosts/{$domain}", [], 30, 'openlitespeed', 'vhost.delete');
    }

    public function issueSsl(string $domain): array
    {
        return $this->request('post', "/vhosts/{$domain}/ssl", [], 60, 'openlitespeed', 'ssl.issue');
    }

    public function createSystemDatabase(array $payload): array
    {
        return $this->request('post', '/databases', $payload, 30, 'mariadb', 'database.create');
    }

    public function deleteSystemDatabase(string $dbName, string $dbUser): array
    {
        return $this->request('delete', '/databases', [
            'db_name' => $dbName,
            'db_user' => $dbUser,
        ], 30, 'mariadb', 'database.delete');
    }

    public function manageFtpAccount(string $action, array $payload): array
    {
        return $this->request('post', '/ftp', array_merge(['action' => $action], $payload), 30, 'pure-ftpd', "ftp.{$action}");
    }

    public function createContainer(array $payload): array
    {
        return $this->request('post', '/containers', $payload, 60, 'lxd', 'container.create');
    }

    public function manageContainer(string $containerName, string $action, array $payload = []): array
    {
        return $this->request('post', "/containers/{$containerName}/{$action}", $payload, 60, 'lxd', "container.{$action}");
    }

    public function getContainerMetrics(string $containerName): array
    {
        return $this->request('get', "/containers/{$containerName}/metrics", [], 10, 'lxd', 'container.metrics');
    }

    public function listFiles(string $username, string $path = '/'): array
    {
        return $this->request('get', '/files', ['username' => $username, 'path' => $path], 10, 'file-manager', 'file.list');
    }

    public function readFile(string $username, string $path): array
    {
        return $this->request('get', '/files/content', ['username' => $username, 'path' => $path], 10, 'file-manager', 'file.read');
    }

    public function writeFile(string $username, string $path, string $content): array
    {
        return $this->request('put', '/files/content', [
            'username' => $username,
            'path' => $path,
            'content' => $content,
        ], 30, 'file-manager', 'file.write');
    }

    public function createDirectory(string $username, string $path): array
    {
        return $this->request('post', '/files/mkdir', ['username' => $username, 'path' => $path], 15, 'file-manager', 'file.mkdir');
    }

    public function uploadFile(string $username, string $path, string $localFilePath): array
    {
        if ($urlError = $this->validateBaseUrl()) {
            return $this->fail($urlError, 422, 'file-manager', 'file.upload', [
                'username' => $username,
                'path' => $path,
            ]);
        }

        $url = rtrim($this->baseUrl, '/') . '/files/upload';

        try {
            $stream = fopen($localFilePath, 'r');
            $response = $this->client(60)
                ->attach('file', $stream, basename($localFilePath))
                ->post($url, ['username' => $username, 'path' => $path]);

            if (is_resource($stream)) {
                fclose($stream);
            }

            return $this->formatResponse($response->status(), $response->json() ?? [], 'file-manager', 'file.upload', [
                'username' => $username,
                'path' => $path,
            ]);
        } catch (ConnectionException $e) {
            return $this->fail('Tidak dapat terhubung ke Server Agent.', 503, 'file-manager', 'file.upload', ['error' => $e->getMessage()]);
        } catch (Throwable $e) {
            return $this->fail('Gagal mengunggah file ke Server Agent.', 500, 'file-manager', 'file.upload', ['error' => $e->getMessage()]);
        }
    }

    public function renamePath(string $username, string $oldPath, string $newPath): array
    {
        return $this->request('patch', '/files/rename', [
            'username' => $username,
            'old_path' => $oldPath,
            'new_path' => $newPath,
        ], 15, 'file-manager', 'file.rename');
    }

    public function deletePath(string $username, string $path): array
    {
        return $this->request('delete', '/files', ['username' => $username, 'path' => $path], 15, 'file-manager', 'file.delete');
    }

    public static function isHttpsUrl(?string $url): bool
    {
        if (blank($url)) {
            return false;
        }

        $trimmed = trim($url);
        $scheme = parse_url($trimmed, PHP_URL_SCHEME);
        $host = parse_url($trimmed, PHP_URL_HOST);

        return is_string($scheme)
            && strtolower($scheme) === 'https'
            && is_string($host)
            && $host !== '';
    }

    private function validateBaseUrl(): ?string
    {
        if (blank($this->baseUrl)) {
            return 'URL Server Agent belum dikonfigurasi.';
        }

        if (app()->isProduction() && ! self::isHttpsUrl($this->baseUrl)) {
            return 'SERVER_API_URL wajib menggunakan HTTPS (https://) saat mode API di lingkungan produksi.';
        }

        return null;
    }

    private function client(int $timeout): PendingRequest
    {
        return Http::withToken($this->token)
            ->acceptJson()
            ->timeout($timeout);
    }

    private function request(string $method, string $endpoint, array $payload, int $timeout, string $service, string $action): array
    {
        if ($urlError = $this->validateBaseUrl()) {
            return $this->fail($urlError, 422, $service, $action, $payload);
        }

        $url = rtrim($this->baseUrl, '/') . $endpoint;

        try {
            $response = $this->client($timeout)->{$method}($url, $payload);

            return $this->formatResponse($response->status(), $response->json() ?? [], $service, $action, $payload);
        } catch (ConnectionException $e) {
            return $this->fail('Server fisik tidak terjangkau atau timeout.', 503, $service, $action, array_merge($payload, ['error' => $e->getMessage()]));
        } catch (Throwable $e) {
            return $this->fail('Terjadi kesalahan komunikasi dengan Server Agent.', 500, $service, $action, array_merge($payload, ['error' => $e->getMessage()]));
        }
    }

    private function formatResponse(int $status, array $body, string $service, string $action, array $payload): array
    {
        if (in_array($action, ['agent.ping', 'agent.metrics'], true) && $status >= 200 && $status < 300 && $body === []) {
            return $this->fail('Respons Server Agent tidak valid.', 502, $service, $action, $payload);
        }

        if (in_array($status, [404, 501], true)) {
            return $this->fail(
                $body['message'] ?? 'Layanan atau endpoint ini belum tersedia di node server.',
                $status,
                $service,
                $action,
                $payload
            );
        }

        $success = $status >= 200 && $status < 300 && ($body['success'] ?? true);
        $message = $body['message'] ?? ($success ? 'Permintaan berhasil diproses.' : 'Server Agent mengembalikan error.');

        if (! str_ends_with($action, '.metrics') && ! str_ends_with($action, '.list') && ! str_ends_with($action, '.read') && ! str_ends_with($action, '.usage')) {
            $this->recordLog($service, $success ? 'ok' : 'error', $action, $message, $payload, $body, $success ? 'success' : 'failed');
        }

        return [
            'success' => (bool) $success,
            'message' => $message,
            'data' => $body['data'] ?? $body,
            'status_code' => $status,
        ];
    }

    private function fail(string $message, int $statusCode, string $service, string $action, array $payload): array
    {
        $this->recordLog($service, 'error', $action, $message, $payload, ['status_code' => $statusCode], 'failed');

        return [
            'success' => false,
            'message' => $message,
            'data' => [],
            'status_code' => $statusCode,
        ];
    }

    private function recordLog(string $service, string $level, string $action, string $message, array $payload, array $response, string $status): void
    {
        try {
            ProvisioningLog::query()->create([
                'user_id' => auth()->id(),
                'driver' => 'api',
                'service' => $service,
                'level' => $level,
                'action' => $action,
                'message' => $message,
                'payload' => $payload,
                'response' => $response,
                'status' => $status,
            ]);
        } catch (Throwable) {
            // Skip logging if database is unavailable.
        }
    }
}
