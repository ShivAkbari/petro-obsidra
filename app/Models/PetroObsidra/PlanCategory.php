<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanCategory extends Model
{
    protected $table = 'plan_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function plans(): HasMany
    {
        return $this->hasMany(ServicePlan::class, 'category_id');
    }
}
