<?php

namespace PetroObsidra\Modules\Plans\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PetroObsidra\Modules\Api\Services\AuditLogger;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\PlanPurchase;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Models\User;
use RuntimeException;

class PlanPurchaseService
{
    public function __construct(
        private AuditLogger $audit,
        private PlanServerProvisioner $provisioner
    ) {
    }

    /**
     * Activate a plan directly for a customer (development/testing activation without payment gateway).
     *
     * @return array{purchase: PlanPurchase, service: CustomerService, deduplicated: bool}
     */
    public function activateDirectForCustomer(
        User $user,
        ServicePlan $plan,
        ?string $idempotencyKey = null,
        bool $allowPrivate = false,
        array $metadata = [],
        string $paymentMethod = PlanPurchase::METHOD_MANUAL_TEST_ACTIVATION
    ): array {
        if (!$plan->is_active) {
            throw new RuntimeException('This plan is currently inactive and cannot be activated.');
        }

        if (!$allowPrivate && $plan->visibility !== ServicePlan::VISIBILITY_PUBLIC) {
            throw new RuntimeException('You are not authorized to activate a private plan.');
        }

        $result = DB::transaction(function () use ($user, $plan, $idempotencyKey, $metadata, $paymentMethod) {
            if ($idempotencyKey !== null && $idempotencyKey !== '') {
                $existingPurchase = PlanPurchase::query()
                    ->where('idempotency_key', $idempotencyKey)
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if ($existingPurchase !== null) {
                    return [
                        'purchase' => $existingPurchase,
                        'service' => $existingPurchase->customerService,
                        'deduplicated' => true,
                    ];
                }
            }

            $now = CarbonImmutable::now();
            $expiresAt = CustomerService::calculateExpiresAt($plan->billing_cycle, $now);

            $purchase = PlanPurchase::create([
                'purchase_uuid' => (string) Str::uuid(),
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'category_id' => $plan->category_id,
                'plan_name_snapshot' => $plan->name,
                'price_minor_snapshot' => (int) $plan->price_minor,
                'currency_snapshot' => $plan->currency,
                'billing_cycle_snapshot' => $plan->billing_cycle,
                'resource_snapshot' => $plan->resourceSnapshot(),
                'payment_method' => $paymentMethod,
                'status' => PlanPurchase::STATUS_COMPLETED,
                'idempotency_key' => $idempotencyKey ?: null,
                'activated_at' => $now,
                'metadata' => array_merge($metadata, ['activation_mode' => $paymentMethod]),
            ]);

            $service = CustomerService::create([
                'service_uuid' => (string) Str::uuid(),
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'category_id' => $plan->category_id,
                'purchase_id' => $purchase->id,
                'plan_name' => $plan->name,
                'billing_cycle' => $plan->billing_cycle,
                'status' => CustomerService::STATUS_ACTIVE,
                'provisioning_status' => CustomerService::PROVISIONING_NOT_PROVISIONED,
                'resource_limits' => $plan->resourceSnapshot(),
                'activated_at' => $now,
                'expires_at' => $expiresAt,
            ]);

            $this->audit->record(
                integrationKey: 'plans',
                action: 'plan.manual_test_activation',
                status: 'completed',
                actorType: 'customer',
                actorId: (string) $user->id,
                targetType: 'customer_service',
                targetId: $service->service_uuid,
                context: [
                    'plan_id' => $plan->id,
                    'purchase_uuid' => $purchase->purchase_uuid,
                    'payment_method' => $paymentMethod,
                ]
            );

            return [
                'purchase' => $purchase,
                'service' => $service,
                'deduplicated' => false,
            ];
        });

        if (!$result['deduplicated'] && $result['service'] !== null) {
            $result['service'] = $this->provisioner->provisionForService($result['service'], $user, $plan);
        }

        return $result;
    }
}
