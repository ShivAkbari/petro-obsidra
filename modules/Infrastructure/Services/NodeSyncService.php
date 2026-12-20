<?php

namespace PetroObsidra\Modules\Infrastructure\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\PetroObsidra\InfrastructureNodeMapping;
use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;
use Throwable;

class NodeSyncService
{
    public function __construct(private ProviderRegistry $registry)
    {
    }

    public function nodeCacheKey(InfrastructureProvider $provider): string
    {
        return sprintf(
            'petro:provider:%s:conn:%s:nodes',
            $provider->provider_uuid,
            $provider->connection_id
        );
    }

    public function invalidateCache(InfrastructureProvider $provider): void
    {
        Cache::forget($this->nodeCacheKey($provider));
    }

    /**
     * Synchronize nodes for a single provider connection with strict provider/connection scoping.
     *
     * @return array{synced: int, created_mappings: int, updated_mappings: int, status: string}
     */
    public function syncProviderNodes(InfrastructureProvider $provider, bool $forceRefresh = false): array
    {
        $lockKey = 'petro:lock:sync:nodes:' . $provider->provider_uuid . ':' . $provider->connection_id;
        $lockTtl = (int) config('petro_obsidra.sync.lock_ttl_seconds', 30);

        $lock = Cache::lock($lockKey, $lockTtl);
        if (!$lock->get()) {
            return [
                'synced' => 0,
                'created_mappings' => 0,
                'updated_mappings' => 0,
                'status' => 'locked',
            ];
        }

        try {
            if ($forceRefresh) {
                $this->invalidateCache($provider);
            }

            $provider->forceFill([
                'sync_status' => InfrastructureProvider::SYNC_SYNCING,
                'last_error' => null,
            ])->save();

            $adapter = $this->registry->resolve($provider->provider_type);
            $ttl = (int) config('petro_obsidra.sync.node_cache_ttl_seconds', 60);

            $remoteNodes = Cache::remember(
                $this->nodeCacheKey($provider),
                $ttl,
                fn () => $adapter->fetchNodes($provider)
            );

            $created = 0;
            $updated = 0;

            DB::transaction(function () use ($provider, $remoteNodes, &$created, &$updated) {
                foreach ($remoteNodes as $remote) {
                    $externalId = (string) $remote['external_node_id'];
                    $hash = hash('sha256', json_encode($remote, JSON_THROW_ON_ERROR));

                    $mapping = InfrastructureNodeMapping::query()
                        ->where('provider_id', $provider->id)
                        ->where('connection_id', $provider->connection_id)
                        ->where('external_node_id', $externalId)
                        ->first();

                    if ($mapping !== null) {
                        if ($mapping->sync_hash !== $hash) {
                            $this->applyNodeAttributes($mapping->node, $remote);
                            $mapping->forceFill([
                                'sync_hash' => $hash,
                                'sync_status' => 'synced',
                                'last_synced_at' => now(),
                                'last_error' => null,
                            ])->save();
                            $updated++;
                        }
                        continue;
                    }

                    // Match existing local node by FQDN only if not yet mapped to another provider
                    $localNode = Node::query()
                        ->where('fqdn', $remote['fqdn'])
                        ->whereNotIn('id', InfrastructureNodeMapping::query()->select('node_id'))
                        ->first();

                    if ($localNode !== null) {
                        $this->applyNodeAttributes($localNode, $remote);
                        InfrastructureNodeMapping::create([
                            'node_id' => $localNode->id,
                            'provider_id' => $provider->id,
                            'connection_id' => $provider->connection_id,
                            'external_node_id' => $externalId,
                            'sync_hash' => $hash,
                            'sync_status' => 'synced',
                            'last_synced_at' => now(),
                        ]);
                        $created++;
                    }
                }
            });

            $provider->forceFill([
                'sync_status' => InfrastructureProvider::SYNC_HEALTHY,
                'last_synced_at' => now(),
                'last_error' => null,
            ])->save();

            return [
                'synced' => count($remoteNodes),
                'created_mappings' => $created,
                'updated_mappings' => $updated,
                'status' => InfrastructureProvider::SYNC_HEALTHY,
            ];
        } catch (Throwable $e) {
            $this->invalidateCache($provider);
            $provider->forceFill([
                'sync_status' => InfrastructureProvider::SYNC_FAILED,
                'last_error' => $e->getMessage(),
            ])->save();

            throw $e;
        } finally {
            $lock->release();
        }
    }

    private function applyNodeAttributes(?Node $node, array $remote): void
    {
        if ($node === null) {
            return;
        }

        $node->forceFill([
            'name' => $remote['name'] ?? $node->name,
            'memory' => (int) ($remote['memory_mb'] ?? $node->memory),
            'disk' => (int) ($remote['disk_mb'] ?? $node->disk),
            'maintenance_mode' => (bool) ($remote['maintenance_mode'] ?? $node->maintenance_mode),
        ])->save();
    }
}
