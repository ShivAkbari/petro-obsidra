<?php

namespace PetroObsidra\Modules\Infrastructure\Contracts;

use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;

interface InfrastructureProviderInterface
{
    public function getProviderType(): string;

    /**
     * Check connectivity & credentials for a specific provider connection.
     *
     * @return array{healthy: bool, latency_ms: int, error: string|null}
     */
    public function healthCheck(InfrastructureProvider $provider): array;

    /**
     * Fetch live nodes/hosts directly from the provider connection.
     *
     * @return array<int, array{
     *   external_node_id: string,
     *   name: string,
     *   fqdn: string,
     *   memory_mb: int,
     *   disk_mb: int,
     *   maintenance_mode: bool,
     *   raw: array
     * }>
     */
    public function fetchNodes(InfrastructureProvider $provider): array;

    /**
     * Fetch live workloads/servers directly from the provider connection.
     *
     * @return array<int, array{external_resource_id: string, name: string, status: string, node_external_id: string|null}>
     */
    public function fetchResources(InfrastructureProvider $provider): array;
}
