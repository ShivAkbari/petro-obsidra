# External Integrations

All external integrations are **credential-gated** via `config/petro_obsidra.php` and `integration_configurations`. No fake success responses are returned when credentials are missing.

## Status Matrix
| Integration | Contract | Implementation Status |
| --- | --- | --- |
| **OBSIDRA Core** | `ObsidraCoreInterface` | `ObsidraCoreClient` implemented (entitlements, provisioning status, notifications) |
| **Razorpay** | `RazorpayIntegrationInterface` | `RazorpayWebhookVerifier` implemented (HMAC-SHA256 verification); billing remains in OBSIDRA Core |
| **Discord** | `DiscordIntegrationInterface` | Contract defined; awaiting `DISCORD_*` credentials for OAuth & role rewards |
| **Cloudflare** | `CloudflareIntegrationInterface` | Contract defined; awaiting `CLOUDFLARE_API_TOKEN` & `CLOUDFLARE_ZONE_ID` |
| **Domain Registrars** | `DomainRegistrarInterface` | Contract defined for registrar adapters |
| **Web Hosting** | `WebHostingProviderInterface` | Contract defined for cPanel/DirectAdmin/Enhance adapters |
| **VPS Providers** | `VpsProviderInterface` | Contract defined for Proxmox/VirtFusion/Cloud-init adapters |
