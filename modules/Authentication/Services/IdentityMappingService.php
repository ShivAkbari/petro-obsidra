<?php

namespace PetroObsidra\Modules\Authentication\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Pterodactyl\Models\PetroObsidra\ObsidraIdentityMapping;
use Pterodactyl\Models\User;

class IdentityMappingService
{
    /**
     * Resolve an active local user from an OIDC subject and issuer.
     */
    public function findActiveUserByOidc(string $issuer, string $subject): ?User
    {
        $mapping = ObsidraIdentityMapping::query()
            ->where('oidc_issuer', rtrim($issuer, '/'))
            ->where('oidc_subject', $subject)
            ->where('link_status', ObsidraIdentityMapping::STATUS_ACTIVE)
            ->whereNull('revoked_at')
            ->first();

        return $mapping?->user;
    }

    /**
     * Resolve an active local user from an OBSIDRA Core user ID and optional tenant ID.
     */
    public function findActiveUserByObsidraId(string $obsidraUserId, ?string $tenantId = null): ?User
    {
        $query = ObsidraIdentityMapping::query()
            ->where('obsidra_user_id', $obsidraUserId)
            ->where('link_status', ObsidraIdentityMapping::STATUS_ACTIVE)
            ->whereNull('revoked_at');

        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        }

        return $query->first()?->user;
    }

    /**
     * Explicitly link a local Petro-OBSIDRA user to an OBSIDRA Core identity.
     * Never accepts or copies plaintext passwords or password hashes.
     */
    public function linkUser(
        User $user,
        string $obsidraUserId,
        ?string $tenantId = null,
        ?string $oidcIssuer = null,
        ?string $oidcSubject = null,
        string $method = ObsidraIdentityMapping::METHOD_EXPLICIT_LINK,
        array $metadata = []
    ): ObsidraIdentityMapping {
        if (array_key_exists('password', $metadata) || array_key_exists('password_hash', $metadata)) {
            throw new InvalidArgumentException('Password material must never be stored in identity mappings.');
        }

        return DB::transaction(function () use ($user, $obsidraUserId, $tenantId, $oidcIssuer, $oidcSubject, $method, $metadata) {
            return ObsidraIdentityMapping::updateOrCreate(
                [
                    'obsidra_user_id' => $obsidraUserId,
                    'tenant_id' => $tenantId,
                ],
                [
                    'user_id' => $user->id,
                    'oidc_issuer' => $oidcIssuer !== null ? rtrim($oidcIssuer, '/') : null,
                    'oidc_subject' => $oidcSubject,
                    'link_method' => $method,
                    'link_status' => ObsidraIdentityMapping::STATUS_ACTIVE,
                    'metadata' => $metadata,
                    'linked_at' => now(),
                    'revoked_at' => null,
                ]
            );
        });
    }

    public function revokeMapping(string $obsidraUserId, ?string $tenantId = null): int
    {
        $query = ObsidraIdentityMapping::query()
            ->where('obsidra_user_id', $obsidraUserId)
            ->where('link_status', '!=', ObsidraIdentityMapping::STATUS_REVOKED);

        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        }

        return $query->update([
            'link_status' => ObsidraIdentityMapping::STATUS_REVOKED,
            'revoked_at' => now(),
        ]);
    }
}
