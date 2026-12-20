# Petro-OBSIDRA Architecture

## Overview
**Petro-OBSIDRA** is the infrastructure management panel of the **OBSIDRA** hosting ecosystem, built on top of **Pterodactyl Panel v1.11.11** (Laravel 10, PHP 8.2/8.3, React 16, Tailwind CSS 3).

- **OBSIDRA Core** owns customer accounts, billing, subscriptions, Razorpay payments, orders, and product catalogs.
- **Petro-OBSIDRA** owns infrastructure execution: game hosting (Pterodactyl/Wings), node/server synchronization, service ownership mapping, and integration endpoints for future infrastructure providers (VPS, Web Hosting, Dedicated, Domains, Databases).

## Upstream Attribution
The core Pterodactyl Panel source code and MIT license (`LICENSE.md`) are preserved intact. All Petro-OBSIDRA extensions live in dedicated namespaces (`PetroObsidra\Modules\*` and `PetroObsidra\Integrations\*`) registered via `modules/PetroObsidraServiceProvider.php`.

## Module Boundaries
- `modules/Authentication/` — OIDC client (`ObsidraOidcService`), identity mapping (`IdentityMappingService`), and token revocation (`TokenRevocationService`).
- `modules/Infrastructure/` — `InfrastructureProviderInterface`, `ProviderRegistry`, and provider-scoped `NodeSyncService` / `ServerSyncService`.
- `modules/GameHosting/` — `GameHostingEngineInterface` and `PterodactylWingsEngine` wrapping Pterodactyl's native `DaemonRepository` and `DaemonPowerRepository`.
- `modules/Api/` — Versioned `/api/integration/v1` endpoints, HMAC-SHA256 signature verification, idempotent webhook ingestion, and `AuditLogger`.
- `modules/Notifications/` — `NotificationDispatcherInterface` forwarding events to OBSIDRA Core when configured.
- `integrations/` — Contracts and credential-gated clients for `ObsidraCore`, `Razorpay`, `Discord`, `Cloudflare`, `Domains`, `WebHosting`, and `Vps`.

## Implemented vs Planned
- **Implemented:** Modular PSR-4 layout, service provider registration, additive DB schema & Eloquent models, OIDC & identity mapping services, provider-scoped node/resource sync, Integration API v1 + HMAC middleware, dark obsidian theme, and unit tests.
- **Planned:** Full OIDC web login controller/routes for browser SSO, queue worker for `webhook_events` retries, and concrete provider adapters for VPS/WebHosting/Domains/Cloudflare/Discord once live credentials are provisioned.
