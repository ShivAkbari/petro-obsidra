<?php

namespace PetroObsidra\Integrations\ObsidraCore;

use GuzzleHttp\ClientInterface;
use PetroObsidra\Integrations\ObsidraCore\Contracts\ObsidraCoreInterface;
use RuntimeException;

class ObsidraCoreClient implements ObsidraCoreInterface
{
    public function __construct(private ClientInterface $http)
    {
    }

    public function isConfigured(): bool
    {
        $cfg = config('petro_obsidra.obsidra_core', []);

        return (bool) ($cfg['enabled'] ?? false)
            && !empty($cfg['base_url'])
            && !empty($cfg['api_token']);
    }

    public function verifyEntitlement(string $obsidraServiceId): array
    {
        $this->assertConfigured();

        $res = $this->http->request('GET', $this->url("/api/internal/services/{$obsidraServiceId}/entitlement"), [
            'headers' => $this->headers(),
            'timeout' => (int) config('petro_obsidra.obsidra_core.timeout_seconds', 15),
        ]);

        return json_decode((string) $res->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    public function reportProvisioningResult(string $obsidraOrderId, string $status, array $payload = []): bool
    {
        $this->assertConfigured();

        $res = $this->http->request('POST', $this->url("/api/internal/orders/{$obsidraOrderId}/provisioning-status"), [
            'headers' => $this->headers(),
            'json' => [
                'status' => $status,
                'payload' => $payload,
            ],
            'timeout' => (int) config('petro_obsidra.obsidra_core.timeout_seconds', 15),
        ]);

        return $res->getStatusCode() >= 200 && $res->getStatusCode() < 300;
    }

    public function sendNotification(string $obsidraUserId, string $eventType, array $payload = []): bool
    {
        $this->assertConfigured();

        $res = $this->http->request('POST', $this->url('/api/internal/notifications'), [
            'headers' => $this->headers(),
            'json' => [
                'obsidra_user_id' => $obsidraUserId,
                'event_type' => $eventType,
                'payload' => $payload,
            ],
            'timeout' => (int) config('petro_obsidra.obsidra_core.timeout_seconds', 15),
        ]);

        return $res->getStatusCode() >= 200 && $res->getStatusCode() < 300;
    }

    private function url(string $path): string
    {
        return rtrim((string) config('petro_obsidra.obsidra_core.base_url'), '/') . $path;
    }

    private function headers(): array
    {
        return [
            'Authorization' => 'Bearer ' . config('petro_obsidra.obsidra_core.api_token'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    private function assertConfigured(): void
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('OBSIDRA Core integration is not configured or is disabled.');
        }
    }
}
