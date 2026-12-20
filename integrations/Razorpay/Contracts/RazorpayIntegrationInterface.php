<?php

namespace PetroObsidra\Integrations\Razorpay\Contracts;

interface RazorpayIntegrationInterface
{
    public function isConfigured(): bool;

    public function verifyWebhookSignature(string $rawBody, string $signature): bool;
}
