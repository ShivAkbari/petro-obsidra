<?php

namespace PetroObsidra\Modules\Api\Services;

use Pterodactyl\Models\PetroObsidra\IntegrationAuditLog;

class AuditLogger
{
    public function record(
        string $integrationKey,
        string $action,
        string $status,
        string $actorType = 'system',
        ?string $actorId = null,
        ?string $targetType = null,
        ?string $targetId = null,
        ?string $ipAddress = null,
        array $context = []
    ): IntegrationAuditLog {
        return IntegrationAuditLog::create([
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'integration_key' => $integrationKey,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'status' => $status,
            'ip_address' => $ipAddress,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
