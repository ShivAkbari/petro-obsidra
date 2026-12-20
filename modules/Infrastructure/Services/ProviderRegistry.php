<?php

namespace PetroObsidra\Modules\Infrastructure\Services;

use InvalidArgumentException;
use PetroObsidra\Modules\Infrastructure\Contracts\InfrastructureProviderInterface;

class ProviderRegistry
{
    /** @var array<string, InfrastructureProviderInterface> */
    private array $adapters = [];

    public function register(InfrastructureProviderInterface $adapter): void
    {
        $this->adapters[$adapter->getProviderType()] = $adapter;
    }

    public function has(string $providerType): bool
    {
        return isset($this->adapters[$providerType]);
    }

    public function resolve(string $providerType): InfrastructureProviderInterface
    {
        if (!isset($this->adapters[$providerType])) {
            throw new InvalidArgumentException("No infrastructure provider adapter registered for type [{$providerType}].");
        }

        return $this->adapters[$providerType];
    }

    /**
     * @return string[]
     */
    public function registeredTypes(): array
    {
        return array_keys($this->adapters);
    }
}
