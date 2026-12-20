<?php

namespace Pterodactyl\Tests\Unit\PetroObsidra;

use PetroObsidra\Modules\Api\Services\WebhookSignatureVerifier;
use Pterodactyl\Tests\TestCase;

class WebhookSignatureVerifierTest extends TestCase
{
    public function testValidHmacSignatureIsAccepted(): void
    {
        $verifier = new WebhookSignatureVerifier();
        $secret = 'test-integration-secret';
        $timestamp = (string) time();
        $body = '{"event":"service.provisioned"}';
        $sig = 'sha256=' . hash_hmac('sha256', $timestamp . '.' . $body, $secret);

        $this->assertTrue($verifier->verify($body, $sig, $timestamp, $secret));
    }

    public function testExpiredTimestampIsRejected(): void
    {
        $verifier = new WebhookSignatureVerifier();
        $secret = 'test-integration-secret';
        $timestamp = (string) (time() - 3600);
        $body = '{"event":"service.provisioned"}';
        $sig = 'sha256=' . hash_hmac('sha256', $timestamp . '.' . $body, $secret);

        $this->assertFalse($verifier->verify($body, $sig, $timestamp, $secret));
    }

    public function testTamperedPayloadIsRejected(): void
    {
        $verifier = new WebhookSignatureVerifier();
        $secret = 'test-integration-secret';
        $timestamp = (string) time();
        $sig = 'sha256=' . hash_hmac('sha256', $timestamp . '.{"a":1}', $secret);

        $this->assertFalse($verifier->verify('{"a":2}', $sig, $timestamp, $secret));
    }
}
