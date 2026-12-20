<?php

namespace Pterodactyl\Tests\Unit\PetroObsidra;

use PetroObsidra\Modules\Infrastructure\Services\NodeSyncService;
use PetroObsidra\Modules\Infrastructure\Services\ProviderRegistry;
use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;
use Pterodactyl\Tests\TestCase;

class NodeSyncScopingTest extends TestCase
{
    public function testNodeCacheKeysAreStrictlyScopedByProviderAndConnection(): void
    {
        $sync = new NodeSyncService(new ProviderRegistry());

        $providerA = new InfrastructureProvider([
            'provider_uuid' => '11111111-1111-1111-1111-111111111111',
            'connection_id' => 'conn-panel-alpha',
        ]);

        $providerB = new InfrastructureProvider([
            'provider_uuid' => '22222222-2222-2222-2222-222222222222',
            'connection_id' => 'conn-panel-beta',
        ]);

        $keyA = $sync->nodeCacheKey($providerA);
        $keyB = $sync->nodeCacheKey($providerB);

        $this->assertNotSame($keyA, $keyB);
        $this->assertStringContainsString('conn-panel-alpha', $keyA);
        $this->assertStringContainsString('conn-panel-beta', $keyB);
    }
}
