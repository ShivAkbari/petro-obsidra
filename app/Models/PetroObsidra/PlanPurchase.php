<?php

namespace Pterodactyl\Models\PetroObsidra;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Pterodactyl\Models\User;

class PlanPurchase extends Model
{
    public const METHOD_MANUAL_TEST_ACTIVATION = 'manual_test_activation';
    public const METHOD_RAZORPAY = 'razorpay';
    public const METHOD_WALLET = 'wallet';

    public const STATUS_COMPLETED = 'completed';
    public const STATUS_PENDING = 'pending';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REFUNDED = 'refunded';

    protected $table = 'plan_purchases';

    protected $fillable = [
        'purchase_uuid',
        'user_id',
        'plan_id',
        'category_id',
        'plan_name_snapshot',
        'price_minor_snapshot',
        'currency_snapshot',
        'billing_cycle_snapshot',
        'resource_snapshot',
        'payment_method',
        'status',
        'idempotency_key',
        'activated_at',
        'metadata',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'plan_id' => 'integer',
        'category_id' => 'integer',
        'price_minor_snapshot' => 'integer',
        'resource_snapshot' => 'array',
        'activated_at' => 'datetime',
        'metadata' => 'array',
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

    public function customerService(): HasOne
    {
        return $this->hasOne(CustomerService::class, 'purchase_id');
    }
}
