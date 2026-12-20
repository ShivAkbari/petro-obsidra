<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class InfrastructureProvider extends Model
{
    public const TYPE_WINGS = 'wings';
    public const TYPE_VPS = 'vps';
    public const TYPE_WEB_HOSTING = 'webhosting';
    public const TYPE_DOMAINS = 'domains';
    public const TYPE_DEDICATED = 'dedicated';
    public const TYPE_DATABASE = 'database';

    public const SYNC_PENDING = 'pending';
    public const SYNC_SYNCING = 'syncing';
    public const SYNC_HEALTHY = 'healthy';
    public const SYNC_FAILED = 'failed';

    protected $table = 'infrastructure_providers';

    protected $hidden = ['encrypted_credentials'];

    protected $fillable = [
        'provider_uuid',
        'connection_id',
        'provider_type',
        'name',
        'endpoint_url',
        'encrypted_credentials',
        'capabilities',
        'is_active',
        'sync_status',
        'last_synced_at',
        'last_error',
    ];

    protected $casts = [
        'capabilities' => 'array',
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function nodeMappings(): HasMany
    {
        return $this->hasMany(InfrastructureNodeMapping::class, 'provider_id');
    }

    public function serviceOwnerships(): HasMany
    {
        return $this->hasMany(ServiceOwnership::class, 'provider_id');
    }

    public function setCredentials(array $credentials): void
    {
        $this->encrypted_credentials = Crypt::encryptString(json_encode($credentials, JSON_THROW_ON_ERROR));
    }

    public function getCredentials(): array
    {
        if (empty($this->encrypted_credentials)) {
            return [];
        }

        $decoded = json_decode(Crypt::decryptString($this->encrypted_credentials), true);

        return is_array($decoded) ? $decoded : [];
    }
}
