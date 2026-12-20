<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebsitePage extends Model
{
    protected $table = 'website_pages';

    protected $fillable = [
        'slug',
        'title',
        'seo_title',
        'seo_description',
        'is_homepage',
        'is_published',
        'sort_order',
        'published_at',
    ];

    protected $casts = [
        'is_homepage' => 'boolean',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(WebsiteSection::class, 'page_id')->orderBy('sort_order')->orderBy('id');
    }
}
