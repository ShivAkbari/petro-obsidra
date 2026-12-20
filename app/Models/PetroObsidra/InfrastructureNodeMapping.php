<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pterodactyl\Models\Node;

class InfrastructureNodeMapping extends Model
{
    protected $table = 'infrastructure_node_mappings';

    protected $fillable = [
        'node_id',
        'provider_id',
        'connection_id',
        'external_node_id',
        'sync_hash',
        'sync_status',
        'last_synced_at',
        'last_error',
    ];

    protected $casts = [
        'node_id' => 'integer',
        'provider_id' => 'integer',
        'last_synced_at' => 'datetime',
    ];

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(InfrastructureProvider::class, 'provider_id');
    }
}
