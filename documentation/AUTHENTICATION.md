# Authentication & Identity Synchronization

## Security Guarantees
- **No Plaintext Passwords:** Petro-OBSIDRA never reads, transmits, or stores plaintext passwords.
- **No Blind Hash Copying:** Password hashes from other Pterodactyl panels are never copied into `users.password` or `obsidra_identity_mappings.metadata`. `IdentityMappingService::linkUser()` explicitly rejects `password` and `password_hash` keys.
- **Central OIDC Readiness:** `ObsidraOidcService` supports OIDC discovery (`/.well-known/openid-configuration`), authorization URL generation, code exchange, and ID token validation (issuer, audience, nonce, expiry, subject).

## Account Linking & Migration
- Existing Pterodactyl users must link via:
  1. **OIDC Login (`oidc`)**: After verifying OIDC claims, `IdentityMappingService::findActiveUserByOidc()` resolves the local user.
  2. **Explicit Link (`explicit_link` / `admin_link`)**: Via `/api/integration/v1/identity/link` or admin tooling.
  3. **Migration Reset (`migration_reset`)**: Users migrating from legacy panels reset their password or authenticate via OBSIDRA OIDC.

## Token & Link Revocation
- `TokenRevocationService::revokeAllForUser()` deletes all Sanctum/API tokens, clears `remember_token`, and marks `obsidra_identity_mappings` as `revoked` with `revoked_at`.
