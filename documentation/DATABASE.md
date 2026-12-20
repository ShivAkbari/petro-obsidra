# Petro-OBSIDRA Database Architecture

## Design Principles
1. **Non-Destructive:** Existing Pterodactyl tables (`users`, `nodes`, `servers`, `allocations`, `locations`, `eggs`, `nests`, `databases`, `backups`, `schedules`, `api_keys`) are untouched.
2. **Billing Separation:** Customer invoices, payments, and subscriptions remain in **OBSIDRA Core**. Petro-OBSIDRA stores only infrastructure ownership, provisioning state, and identity mappings.
3. **Strict Foreign Keys:** References to `users.id`, `nodes.id`, and `servers.id` use `unsignedInteger` to match Pterodactyl's `increments('id')` schema.

## Added Tables (Migrations)
1. `obsidra_identity_mappings` (`2026_12_20_000001`)
   - Maps `user_id` to `obsidra_user_id`, `tenant_id`, `oidc_issuer`, and `oidc_subject`.
   - Enforces unique `(obsidra_user_id, tenant_id)` and `(oidc_issuer, oidc_subject)`.
2. `infrastructure_providers` (`2026_12_20_000002`)
   - Assigns each connected panel/provider a unique `provider_uuid` and `connection_id`.
   - Stores encrypted credentials (`encrypted_credentials`), `sync_status`, `last_synced_at`, and `last_error`.
3. `infrastructure_node_mappings` (`2026_12_20_000003`)
   - Maps each local `node_id` (unique) to `(provider_id, connection_id, external_node_id)` with `sync_hash` for drift detection.
4. `service_ownerships` & `provisioning_records` (`2026_12_20_000004`)
   - Tracks `obsidra_service_id`, `obsidra_order_id`, `provider_id`, `service_type`, `local_server_id`, `external_resource_id`, and idempotent provisioning attempts.
5. `integration_configurations`, `webhook_events`, `integration_audit_logs` (`2026_12_20_000005`)
   - Stores encrypted per-integration config, idempotent webhook queue/retry state, and immutable audit logs.
