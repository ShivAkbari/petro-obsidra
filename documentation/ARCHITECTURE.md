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
- **Implemented:**
  - Modular PSR-4 layout (`modules/*`, `integrations/*`) and `PetroObsidraServiceProvider`.
  - Additive DB schema & Eloquent models (identity mappings, providers, node mappings, service ownership, webhooks, audit logs, plans/categories/purchases/services, website themes/pages/sections/plan display).
  - OIDC service + `/auth/oidc/redirect` & `/auth/oidc/callback`, `/auth/register`, identity mapping, and token revocation.
  - Provider-scoped node/resource sync (`NodeSyncService`, `ServerSyncService`).
  - Integration API v1 (`/api/integration/v1/*`), Application API `PLANS` resource (`/api/application/plans`), Client Plans & My Plans API (`/api/client/plans`, `/api/client/my-plans`), and Razorpay/Cashfree webhook ingestion (`/api/webhooks/razorpay`, `/api/webhooks/cashfree`).
  - Plans & Websites module with automatic Pterodactyl `Server` provisioning (`PlanServerProvisioner`) and encrypted Razorpay & Cashfree gateways (`/admin/plans/gateways`).
  - Unified Public Website (`/store` or `OBSIDRA_WEBSITE_DOMAIN`), 4-theme Template Engine (`Obsidian`, `Nebula`, `Minimal`, `Gaming`), Admin Website Studio (`/admin/website`), 3-Column Visual Website Editor (`/admin/website/editor`), and Webhooks/Audit Viewer (`/admin/website/logs`).
  - 22 automated PHPUnit unit & feature tests.
- **Planned:**
  - Live external provider adapters for VPS (Proxmox/VirtFusion), Web Hosting (cPanel/DirectAdmin), Domain Registrars, Cloudflare DNS, and Discord role rewards once live credentials are provisioned.
