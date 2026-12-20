<?php

namespace PetroObsidra\Integrations\WebHosting\Contracts;

interface WebHostingProviderInterface
{
    public function getProviderKey(): string;

    public function provisionAccount(array $spec): array;

    public function suspendAccount(string $externalAccountId, string $reason = ''): bool;

    public function unsuspendAccount(string $externalAccountId): bool;

    public function terminateAccount(string $externalAccountId): bool;
}
