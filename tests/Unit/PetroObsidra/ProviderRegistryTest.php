<?php

namespace Pterodactyl\Tests\Unit\PetroObsidra;

use InvalidArgumentException;
use PetroObsidra\Modules\Infrastructure\Contracts\InfrastructureProviderInterface;
use PetroObsidra\Modules\Infrastructure\Services\ProviderRegistry;
use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;
use Pterodactyl\Tests\TestCase;

class ProviderRegistryTest extends TestCase
{
    public function testRegisterAndResolveProviderAdapter(): void
    {
        $registry = new ProviderRegistry();
        $adapter = new class implements InfrastructureProviderInterface {
            public function getProviderType(): string
            {
                return InfrastructureProvider::TYPE_VPS;
            }

            public function healthCheck(InfrastructureProvider $provider): array
            {
                return ['healthy' => true, 'latency_ms' => 1, 'error' => null];
            }

            public function fetchNodes(InfrastructureProvider $provider): array
            {
                return [];
            }

            public function fetchResources(InfrastructureProvider $provider): array
            {
                return [];
            }
        };

        $registry->register($adapter);

        $this->assertTrue($registry->has(InfrastructureProvider::TYPE_VPS));
        $this->assertSame($adapter, $registry->resolve(InfrastructureProvider::TYPE_VPS));
    }

    public function testResolvingUnknownProviderThrows(): void
    {
        $registry = new ProviderRegistry();
        $this->expectException(InvalidArgumentException::class);
        $registry->resolve('unknown');
    }
}
