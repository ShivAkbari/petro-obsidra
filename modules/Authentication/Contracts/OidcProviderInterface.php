<?php

namespace PetroObsidra\Modules\Authentication\Contracts;

interface OidcProviderInterface
{
    public function isConfigured(): bool;

    public function getAuthorizationUrl(string $state, string $nonce): string;

    /**
     * Exchange an authorization code for verified identity claims.
     *
     * @return array{sub: string, iss: string, email: string|null, name: string|null, obsidra_user_id: string|null, tenant_id: string|null}
     */
    public function exchangeCodeForClaims(string $code, string $expectedNonce): array;
}
