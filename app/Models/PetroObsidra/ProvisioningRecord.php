<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProvisioningRecord extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    protected $table = 'provisioning_records';

    protected $fillable = [
        'idempotency_key',
        'obsidra_order_id',
        'obsidra_service_id',
        'provider_id',
        'action',
        'status',
        'payload',
        'result',
        'attempts',
        'last_error',
        'completed_at',
    ];

    protected $casts = [
        'provider_id' => 'integer',
        'payload' => 'array',
        'result' => 'array',
        'attempts' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(InfrastructureProvider::class, 'provider_id');
    }
}
