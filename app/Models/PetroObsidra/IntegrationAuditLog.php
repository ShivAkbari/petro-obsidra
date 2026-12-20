<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;

class IntegrationAuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'integration_audit_logs';

    protected $fillable = [
        'actor_type',
        'actor_id',
        'integration_key',
        'action',
        'target_type',
        'target_id',
        'status',
        'ip_address',
        'context',
        'created_at',
    ];

    protected $casts = [
        'context' => 'array',
        'created_at' => 'datetime',
    ];
}
