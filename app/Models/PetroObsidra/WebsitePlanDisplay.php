<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsitePlanDisplay extends Model
{
    protected $table = 'website_plan_display';

    protected $fillable = [
        'plan_id',
        'show_on_website',
        'is_recommended',
        'badge_text',
        'display_order',
    ];

    protected $casts = [
        'plan_id' => 'integer',
        'show_on_website' => 'boolean',
        'is_recommended' => 'boolean',
        'display_order' => 'integer',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ServicePlan::class, 'plan_id');
    }
}
