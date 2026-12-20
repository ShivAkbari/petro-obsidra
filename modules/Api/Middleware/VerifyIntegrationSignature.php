<?php

namespace PetroObsidra\Modules\Api\Middleware;

use Closure;
use Illuminate\Http\Request;
use PetroObsidra\Modules\Api\Services\AuditLogger;
use PetroObsidra\Modules\Api\Services\WebhookSignatureVerifier;
use Symfony\Component\HttpFoundation\Response;

class VerifyIntegrationSignature
{
    public function __construct(
        private WebhookSignatureVerifier $verifier,
        private AuditLogger $audit
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!config('petro_obsidra.integration_api.enabled', true)) {
            return response()->json(['error' => 'Integration API is disabled.'], 503);
        }

        $signature = (string) $request->header('X-Petro-Signature', '');
        $timestamp = (string) $request->header('X-Petro-Timestamp', '');

        if (!$this->verifier->verify($request->getContent(), $signature, $timestamp)) {
            $this->audit->record(
                integrationKey: 'integration-api',
                action: 'auth.signature_rejected',
                status: 'denied',
                actorType: 'external',
                ipAddress: $request->ip(),
                context: ['path' => $request->path()]
            );

            return response()->json(['error' => 'Invalid or expired integration signature.'], 401);
        }

        return $next($request);
    }
}
