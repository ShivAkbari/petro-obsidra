<?php

namespace PetroObsidra\Modules\Plans\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\PlanCategory;
use Pterodactyl\Models\PetroObsidra\PlanPurchase;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use RuntimeException;

class PlanManagementService
{
    public function createPlan(array $data): ServicePlan
    {
        return ServicePlan::create($this->normalizePlanData($data));
    }

    public function updatePlan(ServicePlan $plan, array $data): ServicePlan
    {
        $plan->update($this->normalizePlanData($data, $plan));

        return $plan->refresh();
    }

    public function toggleActive(ServicePlan $plan): ServicePlan
    {
        $plan->forceFill(['is_active' => !$plan->is_active])->save();

        return $plan;
    }

    public function deletePlan(ServicePlan $plan): void
    {
        $inUse = CustomerService::query()->where('plan_id', $plan->id)->exists()
            || PlanPurchase::query()->where('plan_id', $plan->id)->exists();

        if ($inUse) {
            throw new RuntimeException('Cannot delete a plan that has existing customer purchases or active services. Deactivate it instead.');
        }

        $plan->delete();
    }

    public function createCategory(array $data): PlanCategory
    {
        return PlanCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['slug'] ?? $data['name']),
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? 'fa-cube',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }

    public function getAdminStats(): array
    {
        $totalPlans = ServicePlan::query()->count();
        $activePlans = ServicePlan::query()->where('is_active', true)->count();
        $inactivePlans = $totalPlans - $activePlans;
        $totalActivations = PlanPurchase::query()
            ->where('status', PlanPurchase::STATUS_COMPLETED)
            ->count();

        $activationsByCategory = PlanCategory::query()
            ->leftJoin('plan_purchases', function ($join) {
                $join->on('plan_categories.id', '=', 'plan_purchases.category_id')
                    ->where('plan_purchases.status', '=', PlanPurchase::STATUS_COMPLETED);
            })
            ->select([
                'plan_categories.id',
                'plan_categories.name',
                'plan_categories.slug',
                DB::raw('COUNT(plan_purchases.id) as activations_count'),
            ])
            ->groupBy('plan_categories.id', 'plan_categories.name', 'plan_categories.slug')
            ->orderBy('plan_categories.sort_order')
            ->get();

        $recentPurchases = PlanPurchase::query()
            ->with(['user:id,username,email,name_first,name_last', 'category:id,name,slug'])
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        return [
            'total_plans' => $totalPlans,
            'active_plans' => $activePlans,
            'inactive_plans' => $inactivePlans,
            'total_activations' => $totalActivations,
            'activations_by_category' => $activationsByCategory,
            'recent_purchases' => $recentPurchases,
        ];
    }

    private function normalizePlanData(array $data, ?ServicePlan $existing = null): array
    {
        $features = $data['features'] ?? ($existing?->features ?? []);
        if (is_string($features)) {
            $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $features) ?: [])));
        }

        return [
            'category_id' => (int) ($data['category_id'] ?? $existing?->category_id),
            'egg_id' => array_key_exists('egg_id', $data)
                ? ($data['egg_id'] ? (int) $data['egg_id'] : null)
                : $existing?->egg_id,
            'node_id' => array_key_exists('node_id', $data)
                ? ($data['node_id'] ? (int) $data['node_id'] : null)
                : $existing?->node_id,
            'name' => $data['name'] ?? $existing?->name,
            'slug' => Str::slug($data['slug'] ?? ($data['name'] ?? $existing?->slug ?? '')),
            'description' => $data['description'] ?? $existing?->description,
            'price_minor' => (int) ($data['price_minor'] ?? $existing?->price_minor ?? 0),
            'currency' => strtoupper((string) ($data['currency'] ?? $existing?->currency ?? 'USD')),
            'billing_cycle' => $data['billing_cycle'] ?? $existing?->billing_cycle ?? ServicePlan::CYCLE_MONTHLY,
            'cpu_limit' => (int) ($data['cpu_limit'] ?? $existing?->cpu_limit ?? 0),
            'ram_limit_mb' => (int) ($data['ram_limit_mb'] ?? $existing?->ram_limit_mb ?? 0),
            'storage_limit_mb' => (int) ($data['storage_limit_mb'] ?? $existing?->storage_limit_mb ?? 0),
            'bandwidth_limit_mb' => (int) ($data['bandwidth_limit_mb'] ?? $existing?->bandwidth_limit_mb ?? 0),
            'database_limit' => (int) ($data['database_limit'] ?? $existing?->database_limit ?? 0),
            'backup_limit' => (int) ($data['backup_limit'] ?? $existing?->backup_limit ?? 0),
            'server_limit' => (int) ($data['server_limit'] ?? $existing?->server_limit ?? 1),
            'features' => $features,
            'allowed_gateways' => array_values(array_unique(array_filter(
                (array) ($data['allowed_gateways'] ?? $existing?->allowed_gateways ?? [])
            ))),
            'visibility' => $data['visibility'] ?? $existing?->visibility ?? ServicePlan::VISIBILITY_PUBLIC,
            'is_active' => array_key_exists('is_active', $data)
                ? (bool) $data['is_active']
                : ($existing?->is_active ?? true),
            'sort_order' => (int) ($data['sort_order'] ?? $existing?->sort_order ?? 0),
        ];
    }
}
