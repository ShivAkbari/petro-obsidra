<?php

namespace PetroObsidra\Integrations\Domains\Contracts;

interface DomainRegistrarInterface
{
    public function getRegistrarKey(): string;

    public function checkAvailability(string $domain): array;

    public function registerDomain(string $domain, int $years, array $contacts): array;

    public function updateNameservers(string $domain, array $nameservers): bool;
}
