<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;

class WebsiteTheme extends Model
{
    protected $table = 'website_themes';

    protected $fillable = [
        'key',
        'name',
        'description',
        'is_active',
        'design_tokens',
        'header_config',
        'footer_config',
        'branding',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'design_tokens' => 'array',
        'header_config' => 'array',
        'footer_config' => 'array',
        'branding' => 'array',
    ];
}
