<?php

namespace PetroObsidra\Modules\Api\Services;

class WebhookSignatureVerifier
{
    public function verify(string $rawBody, string $signatureHeader, string $timestampHeader, ?string $secret = null): bool
    {
        $secret = $secret ?? (string) config('petro_obsidra.integration_api.hmac_secret', '');
        if ($secret === '' || $signatureHeader === '' || $timestampHeader === '') {
            return false;
        }

        if (!ctype_digit($timestampHeader)) {
            return false;
        }

        $tolerance = (int) config('petro_obsidra.integration_api.timestamp_tolerance_seconds', 300);
        if (abs(time() - (int) $timestampHeader) > $tolerance) {
            return false;
        }

        $signedPayload = $timestampHeader . '.' . $rawBody;
        $expected = hash_hmac('sha256', $signedPayload, $secret);
        $provided = str_starts_with($signatureHeader, 'sha256=')
            ? substr($signatureHeader, 7)
            : $signatureHeader;

        return hash_equals($expected, $provided);
    }
}
