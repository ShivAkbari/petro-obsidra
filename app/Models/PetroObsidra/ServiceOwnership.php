<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;

class ServiceOwnership extends Model
{
    protected $table = 'service_ownerships';

    protected $fillable = [
        'obsidra_service_id',
        'obsidra_user_id',
        'tenant_id',
        'user_id',
        'provider_id',
        'service_type',
        'local_server_id',
        'external_resource_id',
        'status',
        'metadata',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'provider_id' => 'integer',
        'local_server_id' => 'integer',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(InfrastructureProvider::class, 'provider_id');
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class, 'local_server_id');
    }
}
