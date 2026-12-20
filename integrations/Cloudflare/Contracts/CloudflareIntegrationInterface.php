<?php

namespace PetroObsidra\Integrations\Cloudflare\Contracts;

interface CloudflareIntegrationInterface
{
    public function isConfigured(): bool;

    public function upsertDnsRecord(string $zoneId, string $type, string $name, string $content, int $ttl = 1, bool $proxied = false): array;

    public function deleteDnsRecord(string $zoneId, string $recordId): bool;
}
