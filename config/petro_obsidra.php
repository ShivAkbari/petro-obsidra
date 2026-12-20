<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Petro-OBSIDRA Identity & Branding
    |--------------------------------------------------------------------------
    */
    'brand' => [
        'name' => env('PETRO_OBSIDRA_BRAND_NAME', 'PETRO-OBSIDRA'),
        'ecosystem' => 'OBSIDRA',
        'theme' => 'obsidian-forest',
    ],

    /*
    |--------------------------------------------------------------------------
    | OBSIDRA Core Integration
    |--------------------------------------------------------------------------
    | Central business, billing, and customer identity control plane.
    | All secrets must be supplied via environment variables.
    */
    'obsidra_core' => [
        'enabled' => env('OBSIDRA_CORE_ENABLED', false),
        'base_url' => env('OBSIDRA_CORE_URL', ''),
        'api_token' => env('OBSIDRA_CORE_API_TOKEN', ''),
        'webhook_secret' => env('OBSIDRA_CORE_WEBHOOK_SECRET', ''),
        'timeout_seconds' => (int) env('OBSIDRA_CORE_TIMEOUT', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Central OIDC Authentication (OBSIDRA Identity)
    |--------------------------------------------------------------------------
    | Prepared for OIDC central login. Password sync is intentionally disabled.
    */
    'oidc' => [
        'enabled' => env('OBSIDRA_OIDC_ENABLED', false),
        'issuer' => env('OBSIDRA_OIDC_ISSUER', ''),
        'client_id' => env('OBSIDRA_OIDC_CLIENT_ID', ''),
        'client_secret' => env('OBSIDRA_OIDC_CLIENT_SECRET', ''),
        'redirect_uri' => env('OBSIDRA_OIDC_REDIRECT_URI', ''),
        'scopes' => explode(' ', env('OBSIDRA_OIDC_SCOPES', 'openid profile email')),
        'require_explicit_link' => env('OBSIDRA_OIDC_REQUIRE_EXPLICIT_LINK', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration API (/api/integration/v1)
    |--------------------------------------------------------------------------
    */
    'integration_api' => [
        'enabled' => env('PETRO_INTEGRATION_API_ENABLED', true),
        'hmac_secret' => env('PETRO_INTEGRATION_HMAC_SECRET', ''),
        'timestamp_tolerance_seconds' => (int) env('PETRO_INTEGRATION_TIMESTAMP_TOLERANCE', 300),
        'max_webhook_retries' => (int) env('PETRO_INTEGRATION_MAX_RETRIES', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Infrastructure Synchronization
    |--------------------------------------------------------------------------
    | Cache keys are strictly scoped by provider_uuid and connection_id so
    | node/server state never leaks across connected panels or providers.
    */
    'sync' => [
        'node_cache_ttl_seconds' => (int) env('PETRO_NODE_CACHE_TTL', 60),
        'server_cache_ttl_seconds' => (int) env('PETRO_SERVER_CACHE_TTL', 30),
        'lock_ttl_seconds' => (int) env('PETRO_SYNC_LOCK_TTL', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Plans & Automatic Server Provisioning
    |--------------------------------------------------------------------------
    */
    'plans' => [
        'allow_panel_only_server' => env('PETRO_ALLOW_PANEL_ONLY_SERVER', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Unified Website & Storefront Routing
    |--------------------------------------------------------------------------
    */
    'website' => [
        'website_domain' => env('OBSIDRA_WEBSITE_DOMAIN', ''),
        'panel_domain' => env('OBSIDRA_PANEL_DOMAIN', ''),
        'panel_url' => env('OBSIDRA_PANEL_URL', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | External Provider Integrations (Credential-Gated)
    |--------------------------------------------------------------------------
    */
    'integrations' => [
        'razorpay' => [
            'enabled' => env('RAZORPAY_INTEGRATION_ENABLED', false),
            'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
        ],
        'discord' => [
            'enabled' => env('DISCORD_INTEGRATION_ENABLED', false),
            'client_id' => env('DISCORD_CLIENT_ID', ''),
            'client_secret' => env('DISCORD_CLIENT_SECRET', ''),
            'bot_token' => env('DISCORD_BOT_TOKEN', ''),
            'guild_id' => env('DISCORD_GUILD_ID', ''),
        ],
        'cloudflare' => [
            'enabled' => env('CLOUDFLARE_INTEGRATION_ENABLED', false),
            'api_token' => env('CLOUDFLARE_API_TOKEN', ''),
            'zone_id' => env('CLOUDFLARE_ZONE_ID', ''),
        ],
    ],
];
