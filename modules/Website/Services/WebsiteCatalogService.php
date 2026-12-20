<?php

namespace PetroObsidra\Modules\Website\Services;

use PetroObsidra\Modules\Plans\Services\PaymentGatewayManager;
use Pterodactyl\Models\PetroObsidra\PlanCategory;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Models\PetroObsidra\WebsitePlanDisplay;

class WebsiteCatalogService
{
    public function __construct(private PaymentGatewayManager $gateways)
    {
    }

    /**
     * Fetch live public hosting plans directly from the internal DB (zero API keys).
     */
    public function getPublicCatalog(?string $categorySlug = null): array
    {
        $categories = PlanCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'description', 'icon']);

        $displayMap = WebsitePlanDisplay::query()
            ->get()
            ->keyBy('plan_id');

        $query = ServicePlan::query()
            ->with('category:id,name,slug,icon')
            ->visibleToCustomer();

        if ($categorySlug !== null && $categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $plans = $query->get()
            ->filter(function (ServicePlan $plan) use ($displayMap) {
                $display = $displayMap->get($plan->id);

                return $display === null || $display->show_on_website;
            })
            ->sortBy(function (ServicePlan $plan) use ($displayMap) {
                $display = $displayMap->get($plan->id);

                return [$display?->display_order ?? $plan->sort_order ?? 0, $plan->price_minor];
            })
            ->values()
            ->map(function (ServicePlan $plan) use ($displayMap) {
                $display = $displayMap->get($plan->id);

                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'slug' => $plan->slug,
                    'description' => $plan->description,
                    'category' => $plan->category ? [
                        'id' => $plan->category->id,
                        'name' => $plan->category->name,
                        'slug' => $plan->category->slug,
                    ] : null,
                    'price_minor' => $plan->price_minor,
                    'formatted_price' => $plan->formattedPrice(),
                    'currency' => $plan->currency,
                    'billing_cycle' => $plan->billing_cycle,
                    'resources' => $plan->resourceSnapshot(),
                    'is_recommended' => (bool) ($display?->is_recommended ?? false),
                    'badge_text' => $display?->badge_text,
                ];
            })
            ->all();

        return [
            'categories' => $categories->toArray(),
            'plans' => $plans,
            'active_gateway' => $this->gateways->getActiveGateway(),
        ];
    }

    public function getAdminPlanDisplayRows()
    {
        $displays = WebsitePlanDisplay::query()->get()->keyBy('plan_id');

        return ServicePlan::query()
            ->with('category:id,name,slug')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (ServicePlan $plan) use ($displays) {
                $d = $displays->get($plan->id);

                return [
                    'plan' => $plan,
                    'show_on_website' => $d ? $d->show_on_website : true,
                    'is_recommended' => $d ? $d->is_recommended : false,
                    'badge_text' => $d?->badge_text ?? '',
                    'display_order' => $d?->display_order ?? $plan->sort_order,
                ];
            });
    }

    public function updatePlanDisplay(int $planId, array $data): WebsitePlanDisplay
    {
        return WebsitePlanDisplay::updateOrCreate(
            ['plan_id' => $planId],
            [
                'show_on_website' => (bool) ($data['show_on_website'] ?? true),
                'is_recommended' => (bool) ($data['is_recommended'] ?? false),
                'badge_text' => $data['badge_text'] ?: null,
                'display_order' => (int) ($data['display_order'] ?? 0),
            ]
        );
    }
}
