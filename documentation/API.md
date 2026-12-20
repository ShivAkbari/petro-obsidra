# Petro-OBSIDRA Integration API (`v1`)

All integration endpoints are versioned under `/api/integration/v1` (defined in `routes/api-integration.php`) and protected by `VerifyIntegrationSignature`.

## Authentication Headers
- `X-Petro-Timestamp`: Unix epoch seconds (must be within `PETRO_INTEGRATION_TIMESTAMP_TOLERANCE`, default `300s`).
- `X-Petro-Signature`: `sha256=<hex>` HMAC-SHA256 of `"{timestamp}.{raw_request_body}"` using `PETRO_INTEGRATION_HMAC_SECRET`.

## Endpoints
| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/integration/v1/health` | Service health, registered providers, OIDC/Core status |
| `GET` | `/api/integration/v1/providers` | List registered infrastructure providers & sync status |
| `POST` | `/api/integration/v1/providers` | Register a new provider with unique `connection_id` |
| `POST` | `/api/integration/v1/providers/{providerUuid}/sync-nodes` | Provider-scoped node sync (`?force=1` invalidates cache) |
| `POST` | `/api/integration/v1/providers/{providerUuid}/sync-resources` | Provider-scoped server/resource sync |
| `POST` | `/api/integration/v1/identity/link` | Link a local `user_id` to `obsidra_user_id` / OIDC subject |
| `POST` | `/api/integration/v1/identity/revoke` | Revoke tokens and identity mappings for a user |
| `POST` | `/api/integration/v1/webhooks/ingest` | Idempotent webhook ingestion (`idempotency_key`) |
| `GET` | `/api/integration/v1/audit-logs` | Retrieve recent `integration_audit_logs` |

## Legacy Pterodactyl APIs
Native `/api/application/*`, `/api/client/*`, and `/api/remote/*` (Wings) routes remain intact for full backward compatibility.
