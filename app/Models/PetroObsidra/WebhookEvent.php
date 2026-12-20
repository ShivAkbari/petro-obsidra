<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSED = 'processed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_DEAD_LETTER = 'dead_letter';

    protected $table = 'webhook_events';

    protected $fillable = [
        'event_uuid',
        'source',
        'event_type',
        'idempotency_key',
        'payload',
        'status',
        'attempts',
        'max_attempts',
        'next_retry_at',
        'processed_at',
        'last_error',
    ];

    protected $casts = [
        'payload' => 'array',
        'attempts' => 'integer',
        'max_attempts' => 'integer',
        'next_retry_at' => 'datetime',
        'processed_at' => 'datetime',
    ];
}
