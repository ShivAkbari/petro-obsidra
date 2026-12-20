# Migration Guide (From Legacy Pterodactyl)

## 1. Zero-Downtime Side-by-Side Setup
Petro-OBSIDRA lives in `petro-obsidra/` and does not alter existing OBSIDRA Core or legacy Pterodactyl installations.

## 2. Database Migration
- Back up your existing Pterodactyl database before running migrations.
- Run `php artisan migrate` inside `petro-obsidra/`. All 5 Petro-OBSIDRA migrations are purely additive.

## 3. User Identity Migration
- Do **not** export/import password hashes across panels.
- Register your existing users in `obsidra_identity_mappings` via `/api/integration/v1/identity/link` (or OIDC first login with verified email/explicit link).
- Trigger password reset or OIDC migration for users without an active OBSIDRA Core account.

## 4. Node & Panel Synchronization Fix
- Register each Wings panel as an `InfrastructureProvider` with a unique `connection_id`.
- Run `POST /api/integration/v1/providers/{providerUuid}/sync-nodes?force=1`.
- Cache keys are scoped to `petro:provider:{provider_uuid}:conn:{connection_id}:nodes`, eliminating cross-panel stale node data.

## Risks & Mitigations
- **Duplicate FQDNs across panels:** `infrastructure_node_mappings` enforces unique `node_id` and `(provider_id, connection_id, external_node_id)` so a node cannot be silently claimed by two providers.
- **Unbuilt frontend assets:** After UI changes, run `yarn build:production` (or `npm run build:production`) before deploying.
