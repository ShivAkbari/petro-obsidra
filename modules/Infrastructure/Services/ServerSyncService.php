<?php

namespace PetroObsidra\Modules\Infrastructure\Services;

use Illuminate\Support\Facades\Cache;
use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;
use Pterodactyl\Models\PetroObsidra\ServiceOwnership;

class ServerSyncService
{
    public function __construct(private ProviderRegistry $registry)
    {
    }

    public function resourceCacheKey(InfrastructureProvider $provider): string
    {
        return sprintf(
            'petro:provider:%s:conn:%s:resources',
            $provider->provider_uuid,
            $provider->connection_id
        );
    }

    public function invalidateCache(InfrastructureProvider $provider): void
    {
        Cache::forget($this->resourceCacheKey($provider));
    }

    /**
     * Fetch provider-scoped resources and reconcile status on ServiceOwnership records.
     *
     * @return array{total_remote: int, reconciled: int}
     */
    public function syncProviderResources(InfrastructureProvider $provider, bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            $this->invalidateCache($provider);
        }

        $adapter = $this->registry->resolve($provider->provider_type);
        $ttl = (int) config('petro_obsidra.sync.server_cache_ttl_seconds', 30);

        $resources = Cache::remember(
            $this->resourceCacheKey($provider),
            $ttl,
            fn () => $adapter->fetchResources($provider)
        );

        $reconciled = 0;
        foreach ($resources as $resource) {
            $updated = ServiceOwnership::query()
                ->where('provider_id', $provider->id)
                ->where('external_resource_id', (string) $resource['external_resource_id'])
                ->update(['status' => $resource['status']]);

            $reconciled += $updated;
        }

        return [
            'total_remote' => count($resources),
            'reconciled' => $reconciled,
        ];
    }
}
