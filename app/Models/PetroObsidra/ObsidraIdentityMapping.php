<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pterodactyl\Models\User;

class ObsidraIdentityMapping extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_PENDING = 'pending';
    public const STATUS_REVOKED = 'revoked';

    public const METHOD_OIDC = 'oidc';
    public const METHOD_EXPLICIT_LINK = 'explicit_link';
    public const METHOD_ADMIN_LINK = 'admin_link';
    public const METHOD_MIGRATION_RESET = 'migration_reset';

    protected $table = 'obsidra_identity_mappings';

    protected $fillable = [
        'user_id',
        'obsidra_user_id',
        'tenant_id',
        'oidc_issuer',
        'oidc_subject',
        'link_method',
        'link_status',
        'metadata',
        'linked_at',
        'revoked_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'metadata' => 'array',
        'linked_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->link_status === self::STATUS_ACTIVE && $this->revoked_at === null;
    }
}
