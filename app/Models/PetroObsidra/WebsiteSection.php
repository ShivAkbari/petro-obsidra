<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteSection extends Model
{
    public const TYPES = [
        'hero' => 'Hero Section',
        'features' => 'Feature Grid',
        'plans' => 'Hosting Plans',
        'stats' => 'Statistics Bar',
        'testimonials' => 'Testimonials',
        'faq' => 'FAQ Accordion',
        'cta' => 'Call to Action',
        'logo_cloud' => 'Logo Cloud',
        'gallery' => 'Image Gallery',
        'contact' => 'Contact & Sales',
        'banner' => 'Image Banner',
        'footer' => 'Footer Section',
    ];

    protected $table = 'website_sections';

    protected $fillable = [
        'page_id',
        'type',
        'label',
        'sort_order',
        'is_visible',
        'draft_config',
        'published_config',
    ];

    protected $casts = [
        'page_id' => 'integer',
        'sort_order' => 'integer',
        'is_visible' => 'boolean',
        'draft_config' => 'array',
        'published_config' => 'array',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(WebsitePage::class, 'page_id');
    }
}
