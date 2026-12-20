<?php

namespace PetroObsidra\Integrations\Vps\Contracts;

interface VpsProviderInterface
{
    public function getProviderKey(): string;

    public function provisionInstance(array $spec): array;

    public function powerAction(string $externalInstanceId, string $action): bool;

    public function terminateInstance(string $externalInstanceId): bool;
}
