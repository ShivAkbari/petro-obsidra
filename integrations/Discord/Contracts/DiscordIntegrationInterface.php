<?php

namespace PetroObsidra\Integrations\Discord\Contracts;

interface DiscordIntegrationInterface
{
    public function isConfigured(): bool;

    public function getOAuthAuthorizeUrl(string $state, string $redirectUri): string;

    public function syncUserRoles(string $discordUserId, array $roleIds): bool;
}
