<?php

namespace PetroObsidra\Integrations\Cashfree\Contracts;

interface CashfreeIntegrationInterface
{
    public function isConfigured(): bool;

    public function createOrder(string $orderId, int $amountMinor, string $currency, array $customer): array;

    public function verifyWebhookSignature(string $rawBody, string $timestamp, string $signature): bool;
}
