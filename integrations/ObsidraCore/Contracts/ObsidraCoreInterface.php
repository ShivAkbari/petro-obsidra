<?php

namespace PetroObsidra\Integrations\ObsidraCore\Contracts;

interface ObsidraCoreInterface
{
    public function isConfigured(): bool;

    public function verifyEntitlement(string $obsidraServiceId): array;

    public function reportProvisioningResult(string $obsidraOrderId, string $status, array $payload = []): bool;

    public function sendNotification(string $obsidraUserId, string $eventType, array $payload = []): bool;
}
