<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Node;

class ServicePlan extends Model
{
    public const CYCLE_ONE_TIME = 'one_time';
    public const CYCLE_DAILY = 'daily';
    public const CYCLE_WEEKLY = 'weekly';
    public const CYCLE_MONTHLY = 'monthly';
    public const CYCLE_YEARLY = 'yearly';

    public const BILLING_CYCLES = [
        self::CYCLE_ONE_TIME,
        self::CYCLE_DAILY,
        self::CYCLE_WEEKLY,
        self::CYCLE_MONTHLY,
        self::CYCLE_YEARLY,
    ];

    public const VISIBILITY_PUBLIC = 'public';
    public const VISIBILITY_PRIVATE = 'private';

    protected $table = 'service_plans';

    protected $fillable = [
        'category_id',
        'egg_id',
        'node_id',
        'name',
        'slug',
        'description',
        'price_minor',
        'currency',
        'billing_cycle',
        'cpu_limit',
        'ram_limit_mb',
        'storage_limit_mb',
        'bandwidth_limit_mb',
        'database_limit',
        'backup_limit',
        'server_limit',
        'features',
        'allowed_gateways',
        'visibility',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'egg_id' => 'integer',
        'node_id' => 'integer',
        'price_minor' => 'integer',
        'cpu_limit' => 'integer',
        'ram_limit_mb' => 'integer',
        'storage_limit_mb' => 'integer',
        'bandwidth_limit_mb' => 'integer',
        'database_limit' => 'integer',
        'backup_limit' => 'integer',
        'server_limit' => 'integer',
        'features' => 'array',
        'allowed_gateways' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PlanCategory::class, 'category_id');
    }

    public function egg(): BelongsTo
    {
        return $this->belongsTo(Egg::class, 'egg_id');
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class, 'node_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(PlanPurchase::class, 'plan_id');
    }

    public function customerServices(): HasMany
    {
        return $this->hasMany(CustomerService::class, 'plan_id');
    }

    public function scopeVisibleToCustomer(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('visibility', self::VISIBILITY_PUBLIC);
    }

    public function resourceSnapshot(): array
    {
        return [
            'cpu_limit' => (int) $this->cpu_limit,
            'ram_limit_mb' => (int) $this->ram_limit_mb,
            'storage_limit_mb' => (int) $this->storage_limit_mb,
            'bandwidth_limit_mb' => (int) $this->bandwidth_limit_mb,
            'database_limit' => (int) $this->database_limit,
            'backup_limit' => (int) $this->backup_limit,
            'server_limit' => (int) $this->server_limit,
            'features' => $this->features ?? [],
        ];
    }

    public function formattedPrice(): string
    {
        return number_format($this->price_minor / 100, 2) . ' ' . strtoupper($this->currency);
    }
}
