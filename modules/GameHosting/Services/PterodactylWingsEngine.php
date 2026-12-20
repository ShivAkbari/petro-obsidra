<?php

namespace PetroObsidra\Modules\GameHosting\Services;

use PetroObsidra\Modules\GameHosting\Contracts\GameHostingEngineInterface;
use PetroObsidra\Modules\Infrastructure\Contracts\InfrastructureProviderInterface;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;
use Pterodactyl\Models\Server;
use Pterodactyl\Repositories\Wings\DaemonPowerRepository;
use Pterodactyl\Repositories\Wings\DaemonConfigurationRepository;
use Throwable;

class PterodactylWingsEngine implements InfrastructureProviderInterface, GameHostingEngineInterface
{
    public function __construct(
        private DaemonConfigurationRepository $daemonRepository,
        private DaemonPowerRepository $powerRepository
    ) {
    }

    public function getProviderType(): string
    {
        return InfrastructureProvider::TYPE_WINGS;
    }

    public function getEngineName(): string
    {
        return 'pterodactyl-wings';
    }

    public function healthCheck(InfrastructureProvider $provider): array
    {
        $started = microtime(true);

        try {
            $nodes = Node::query()
                ->whereHas('location')
                ->whereIn('id', $provider->nodeMappings()->select('node_id'))
                ->get();

            if ($nodes->isEmpty()) {
                return [
                    'healthy' => true,
                    'latency_ms' => (int) round((microtime(true) - $started) * 1000),
                    'error' => null,
                ];
            }

            foreach ($nodes as $node) {
                $this->daemonRepository->setNode($node)->getSystemInformation();
            }

            return [
                'healthy' => true,
                'latency_ms' => (int) round((microtime(true) - $started) * 1000),
                'error' => null,
            ];
        } catch (Throwable $e) {
            return [
                'healthy' => false,
                'latency_ms' => (int) round((microtime(true) - $started) * 1000),
                'error' => $e->getMessage(),
            ];
        }
    }

    public function fetchNodes(InfrastructureProvider $provider): array
    {
        // Local Wings engine reads nodes scoped to this provider or unmapped local nodes
        $nodes = Node::query()
            ->where(function ($q) use ($provider) {
                $q->whereIn('id', $provider->nodeMappings()->select('node_id'))
                    ->orWhereNotIn('id', function ($sub) {
                        $sub->select('node_id')->from('infrastructure_node_mappings');
                    });
            })
            ->get();

        return $nodes->map(fn (Node $node) => [
            'external_node_id' => (string) $node->id,
            'name' => $node->name,
            'fqdn' => $node->fqdn,
            'memory_mb' => (int) $node->memory,
            'disk_mb' => (int) $node->disk,
            'maintenance_mode' => (bool) $node->maintenance_mode,
            'raw' => [
                'uuid' => $node->uuid,
                'scheme' => $node->scheme,
                'daemonListen' => $node->daemonListen,
                'daemonSFTP' => $node->daemonSFTP,
            ],
        ])->all();
    }

    public function fetchResources(InfrastructureProvider $provider): array
    {
        $nodeIds = $provider->nodeMappings()->pluck('node_id');

        return Server::query()
            ->whereIn('node_id', $nodeIds)
            ->get()
            ->map(fn (Server $server) => [
                'external_resource_id' => (string) $server->uuid,
                'name' => $server->name,
                'status' => $server->isSuspended() ? 'suspended' : 'active',
                'node_external_id' => (string) $server->node_id,
            ])
            ->all();
    }

    public function sendPowerSignal(Server $server, string $signal): void
    {
        $this->powerRepository->setServer($server)->send($signal);
    }
}
