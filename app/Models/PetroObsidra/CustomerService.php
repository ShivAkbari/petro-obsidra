<?php

namespace Pterodactyl\Models\PetroObsidra;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pterodactyl\Models\User;

class CustomerService extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_CANCELLED = 'cancelled';

    public const PROVISIONING_NOT_PROVISIONED = 'not_provisioned';
    public const PROVISIONING_QUEUED = 'queued';
    public const PROVISIONING_PROVISIONED = 'provisioned';

    protected $table = 'customer_services';

    protected $fillable = [
        'service_uuid',
        'user_id',
        'plan_id',
        'category_id',
        'purchase_id',
        'plan_name',
        'billing_cycle',
        'status',
        'provisioning_status',
        'resource_limits',
        'activated_at',
        'expires_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'plan_id' => 'integer',
        'category_id' => 'integer',
        'purchase_id' => 'integer',
        'resource_limits' => 'array',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ServicePlan::class, 'plan_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PlanCategory::class, 'category_id');
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(PlanPurchase::class, 'purchase_id');
    }

    public function isExpired(): bool
    {
        if ($this->billing_cycle === ServicePlan::CYCLE_ONE_TIME || $this->expires_at === null) {
            return false;
        }

        return $this->expires_at->isPast();
    }

    public static function calculateExpiresAt(string $billingCycle, CarbonImmutable $activatedAt): ?CarbonImmutable
    {
        return match ($billingCycle) {
            ServicePlan::CYCLE_ONE_TIME => null,
            ServicePlan::CYCLE_DAILY => $activatedAt->addDay(),
            ServicePlan::CYCLE_WEEKLY => $activatedAt->addWeek(),
            ServicePlan::CYCLE_MONTHLY => $activatedAt->addMonthNoOverflow(),
            ServicePlan::CYCLE_YEARLY => $activatedAt->addYearNoOverflow(),
            default => null,
        };
    }
}
