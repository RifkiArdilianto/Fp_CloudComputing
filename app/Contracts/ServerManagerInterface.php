<?php

namespace App\Contracts;

interface ServerManagerInterface
{
    public function ping(): array;

    public function getServerMetrics(): array;

    public function manageService(string $service, string $action): array;

    public function getClientUsage(string $username): array;

    public function createVhost(array $payload): array;

    public function updateVhost(string $domain, array $payload): array;

    public function suspendVhost(string $domain): array;

    public function unsuspendVhost(string $domain): array;

    public function deleteVhost(string $domain): array;

    public function issueSsl(string $domain): array;

    public function createSystemDatabase(array $payload): array;

    public function deleteSystemDatabase(string $dbName, string $dbUser): array;

    public function manageFtpAccount(string $action, array $payload): array;

    public function createContainer(array $payload): array;

    public function manageContainer(string $containerName, string $action, array $payload = []): array;

    public function getContainerMetrics(string $containerName): array;

    public function listFiles(string $username, string $path = '/'): array;

    public function readFile(string $username, string $path): array;

    public function writeFile(string $username, string $path, string $content): array;

    public function createDirectory(string $username, string $path): array;

    public function uploadFile(string $username, string $path, string $localFilePath): array;

    public function renamePath(string $username, string $oldPath, string $newPath): array;

    public function deletePath(string $username, string $path): array;
}
