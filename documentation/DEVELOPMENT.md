# Local Development Guide

## Running Locally
Because Petro-OBSIDRA is a Laravel 10 + React/Webpack application:

1. **Docker (Recommended on Windows without local PHP/Composer):**
   ```bash
   cd petro-obsidra
   cp .env.example .env
   docker compose -f docker-compose.example.yml up -d
   ```
2. **Native PHP + Composer + Node:**
   ```bash
   cd petro-obsidra
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   yarn install
   yarn build:production
   php artisan serve --port=8080
   ```

## Running Tests
- **PHPUnit:**
  ```bash
  ./vendor/bin/phpunit tests/Unit/PetroObsidra
  ```
- **Code Style Check:**
  ```bash
  composer cs:check
  ```
- **Structure Verification (PowerShell):**
  ```powershell
  ./scripts/verify-structure.ps1
  ```
