<?php

namespace PetroObsidra\Modules\Api\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use PetroObsidra\Modules\Api\Services\AuditLogger;
use PetroObsidra\Modules\Api\Services\WebhookProcessor;
use PetroObsidra\Modules\Authentication\Services\IdentityMappingService;
use PetroObsidra\Modules\Authentication\Services\TokenRevocationService;
use PetroObsidra\Modules\Infrastructure\Services\NodeSyncService;
use PetroObsidra\Modules\Infrastructure\Services\ProviderRegistry;
use PetroObsidra\Modules\Infrastructure\Services\ServerSyncService;
use Pterodactyl\Models\PetroObsidra\InfrastructureProvider;
use Pterodactyl\Models\PetroObsidra\IntegrationAuditLog;
use Pterodactyl\Models\User;

class IntegrationApiController extends Controller
{
    public function health(ProviderRegistry $registry): JsonResponse
    {
        return response()->json([
            'service' => 'petro-obsidra',
            'status' => 'ok',
            'api_version' => 'v1',
            'registered_providers' => $registry->registeredTypes(),
            'oidc_configured' => config('petro_obsidra.oidc.enabled', false),
            'obsidra_core_configured' => config('petro_obsidra.obsidra_core.enabled', false),
        ]);
    }

    public function listProviders(): JsonResponse
    {
        $providers = InfrastructureProvider::query()
            ->select([
                'id',
                'provider_uuid',
                'connection_id',
                'provider_type',
                'name',
                'endpoint_url',
                'capabilities',
                'is_active',
                'sync_status',
                'last_synced_at',
                'last_error',
            ])
            ->orderBy('id')
            ->get();

        return response()->json(['data' => $providers]);
    }

    public function registerProvider(Request $request, AuditLogger $audit): JsonResponse
    {
        $validated = $request->validate([
            'connection_id' => 'required|string|max:64|unique:infrastructure_providers,connection_id',
            'provider_type' => 'required|string|in:wings,vps,webhosting,domains,dedicated,database',
            'name' => 'required|string|max:120',
            'endpoint_url' => 'nullable|url|max:512',
            'credentials' => 'nullable|array',
            'capabilities' => 'nullable|array',
        ]);

        $provider = new InfrastructureProvider([
            'provider_uuid' => (string) Str::uuid(),
            'connection_id' => $validated['connection_id'],
            'provider_type' => $validated['provider_type'],
            'name' => $validated['name'],
            'endpoint_url' => $validated['endpoint_url'] ?? null,
            'capabilities' => $validated['capabilities'] ?? [],
            'is_active' => true,
            'sync_status' => InfrastructureProvider::SYNC_PENDING,
        ]);

        if (!empty($validated['credentials'])) {
            $provider->setCredentials($validated['credentials']);
        }

        $provider->save();

        $audit->record(
            integrationKey: 'infrastructure',
            action: 'provider.registered',
            status: 'success',
            actorType: 'integration_api',
            targetType: 'infrastructure_provider',
            targetId: $provider->provider_uuid,
            ipAddress: $request->ip()
        );

        return response()->json(['data' => $provider], 201);
    }

    public function syncNodes(
        string $providerUuid,
        Request $request,
        NodeSyncService $nodeSync,
        AuditLogger $audit
    ): JsonResponse {
        $provider = InfrastructureProvider::query()->where('provider_uuid', $providerUuid)->firstOrFail();
        $force = (bool) $request->boolean('force', false);

        $result = $nodeSync->syncProviderNodes($provider, $force);

        $audit->record(
            integrationKey: 'infrastructure',
            action: 'nodes.sync',
            status: $result['status'],
            actorType: 'integration_api',
            targetType: 'infrastructure_provider',
            targetId: $provider->provider_uuid,
            ipAddress: $request->ip(),
            context: $result
        );

        return response()->json(['data' => $result]);
    }

    public function syncResources(
        string $providerUuid,
        Request $request,
        ServerSyncService $serverSync
    ): JsonResponse {
        $provider = InfrastructureProvider::query()->where('provider_uuid', $providerUuid)->firstOrFail();
        $force = (bool) $request->boolean('force', false);

        return response()->json([
            'data' => $serverSync->syncProviderResources($provider, $force),
        ]);
    }

    public function linkIdentity(
        Request $request,
        IdentityMappingService $identityMapping,
        AuditLogger $audit
    ): JsonResponse {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'obsidra_user_id' => 'required|string|max:64',
            'tenant_id' => 'nullable|string|max:64',
            'oidc_issuer' => 'nullable|url|max:255',
            'oidc_subject' => 'nullable|string|max:255',
            'method' => 'nullable|string|in:oidc,explicit_link,admin_link,migration_reset',
        ]);

        $user = User::query()->findOrFail($validated['user_id']);
        $mapping = $identityMapping->linkUser(
            user: $user,
            obsidraUserId: $validated['obsidra_user_id'],
            tenantId: $validated['tenant_id'] ?? null,
            oidcIssuer: $validated['oidc_issuer'] ?? null,
            oidcSubject: $validated['oidc_subject'] ?? null,
            method: $validated['method'] ?? 'explicit_link'
        );

        $audit->record(
            integrationKey: 'obsidra-core',
            action: 'identity.linked',
            status: 'success',
            actorType: 'integration_api',
            targetType: 'user',
            targetId: (string) $user->id,
            ipAddress: $request->ip(),
            context: ['obsidra_user_id' => $validated['obsidra_user_id']]
        );

        return response()->json(['data' => $mapping]);
    }

    public function revokeIdentity(
        Request $request,
        TokenRevocationService $revocation,
        AuditLogger $audit
    ): JsonResponse {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'obsidra_user_id' => 'nullable|string|max:64',
            'tenant_id' => 'nullable|string|max:64',
        ]);

        $user = User::query()->findOrFail($validated['user_id']);
        $result = $revocation->revokeAllForUser(
            $user,
            $validated['obsidra_user_id'] ?? null,
            $validated['tenant_id'] ?? null
        );

        $audit->record(
            integrationKey: 'obsidra-core',
            action: 'identity.revoked',
            status: 'success',
            actorType: 'integration_api',
            targetType: 'user',
            targetId: (string) $user->id,
            ipAddress: $request->ip(),
            context: $result
        );

        return response()->json(['data' => $result]);
    }

    public function ingestWebhook(Request $request, WebhookProcessor $processor): JsonResponse
    {
        $validated = $request->validate([
            'source' => 'required|string|max:64',
            'event_type' => 'required|string|max:128',
            'idempotency_key' => 'required|string|max:128',
            'payload' => 'required|array',
        ]);

        $event = $processor->ingest(
            $validated['source'],
            $validated['event_type'],
            $validated['idempotency_key'],
            $validated['payload']
        );

        return response()->json(['data' => $event], 202);
    }

    public function auditLogs(Request $request): JsonResponse
    {
        $limit = min(100, max(1, (int) $request->query('limit', 50)));

        $logs = IntegrationAuditLog::query()
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        return response()->json(['data' => $logs]);
    }
}
