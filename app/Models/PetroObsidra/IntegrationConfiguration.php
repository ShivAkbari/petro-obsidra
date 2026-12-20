<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class IntegrationConfiguration extends Model
{
    protected $table = 'integration_configurations';

    protected $hidden = ['encrypted_config'];

    protected $fillable = [
        'integration_key',
        'display_name',
        'is_enabled',
        'encrypted_config',
        'public_settings',
        'last_verified_at',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'public_settings' => 'array',
        'last_verified_at' => 'datetime',
    ];

    public function setConfig(array $config): void
    {
        $this->encrypted_config = Crypt::encryptString(json_encode($config, JSON_THROW_ON_ERROR));
    }

    public function getConfig(): array
    {
        if (empty($this->encrypted_config)) {
            return [];
        }

        $decoded = json_decode(Crypt::decryptString($this->encrypted_config), true);

        return is_array($decoded) ? $decoded : [];
    }
}
