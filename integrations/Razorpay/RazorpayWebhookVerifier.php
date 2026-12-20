<?php

namespace PetroObsidra\Integrations\Razorpay;

use PetroObsidra\Integrations\Razorpay\Contracts\RazorpayIntegrationInterface;

class RazorpayWebhookVerifier implements RazorpayIntegrationInterface
{
    public function isConfigured(): bool
    {
        $cfg = config('petro_obsidra.integrations.razorpay', []);

        return (bool) ($cfg['enabled'] ?? false) && !empty($cfg['webhook_secret']);
    }

    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        if (!$this->isConfigured() || $signature === '') {
            return false;
        }

        $secret = (string) config('petro_obsidra.integrations.razorpay.webhook_secret');
        $expected = hash_hmac('sha256', $rawBody, $secret);

        return hash_equals($expected, $signature);
    }
}
