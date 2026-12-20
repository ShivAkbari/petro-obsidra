# Deployment Guide

## Requirements
- PHP 8.2 or 8.3 with `ext-json`, `ext-mbstring`, `ext-pdo`, `ext-pdo_mysql`, `ext-posix`, `ext-zip`
- Composer 2.x
- MySQL 8.0+ or MariaDB 10.6+
- Redis (recommended for scoped sync locks & caches)
- Node.js 16/18+ & Yarn (for building Webpack frontend assets)
- Pterodactyl Wings v1.11+ on game nodes

## Separate Deployment Steps
1. Copy `petro-obsidra/` to your target server (or build via `Dockerfile` / `docker-compose.example.yml`).
2. Install PHP dependencies: `composer install --no-dev --optimize-autoloader`
3. Configure `.env` (based on `.env.example`) plus Petro-OBSIDRA variables:
   - `APP_NAME="Petro-OBSIDRA"`
   - `PETRO_INTEGRATION_API_ENABLED=true`
   - `PETRO_INTEGRATION_HMAC_SECRET="<strong-random-secret>"`
   - `OBSIDRA_CORE_ENABLED=true|false`
   - `OBSIDRA_CORE_URL="https://obsidra.fun"`
   - `OBSIDRA_CORE_API_TOKEN="..."`
   - `OBSIDRA_OIDC_ENABLED=true|false`
4. Run `php artisan key:generate` (first install only) and `php artisan migrate --force`.
5. Build frontend assets: `yarn install && yarn build:production`.
6. Start queue worker (`php artisan queue:work --queue=high,standard,low --sleep=3 --tries=3`) and scheduler (`* * * * * php artisan schedule:run`).
