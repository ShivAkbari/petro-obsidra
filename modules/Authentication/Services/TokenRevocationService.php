<?php

namespace PetroObsidra\Modules\Authentication\Services;

use Illuminate\Support\Facades\DB;
use Pterodactyl\Models\User;

class TokenRevocationService
{
    public function __construct(private IdentityMappingService $identityMapping)
    {
    }

    /**
     * Revoke all active API tokens, remember tokens, and OBSIDRA identity links for a user.
     */
    public function revokeAllForUser(User $user, ?string $obsidraUserId = null, ?string $tenantId = null): array
    {
        return DB::transaction(function () use ($user, $obsidraUserId, $tenantId) {
            $tokensDeleted = $user->tokens()->delete();
            $user->forceFill(['remember_token' => null])->save();

            $mappingsRevoked = 0;
            if ($obsidraUserId !== null) {
                $mappingsRevoked = $this->identityMapping->revokeMapping($obsidraUserId, $tenantId);
            }

            return [
                'tokens_revoked' => $tokensDeleted,
                'mappings_revoked' => $mappingsRevoked,
            ];
        });
    }
}
