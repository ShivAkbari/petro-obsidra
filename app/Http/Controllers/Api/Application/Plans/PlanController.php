<?php

namespace Pterodactyl\Http\Controllers\Api\Application\Plans;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use PetroObsidra\Modules\Plans\Services\PlanManagementService;
use Pterodactyl\Http\Controllers\Api\Application\ApplicationApiController;
use Pterodactyl\Models\ApiKey;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Services\Acl\Api\AdminAcl;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class PlanController extends ApplicationApiController
{
    public function __construct(private PlanManagementService $plans)
    {
        parent::__construct();
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorizePlanAccess($request, AdminAcl::READ);

        $query = ServicePlan::query()->with(['category:id,name,slug,icon', 'egg:id,name,nest_id', 'node:id,name,fqdn']);

        if ($category = trim((string) $request->query('category', ''))) {
            $query->whereHas('category', fn ($q) => ctype_digit($category) ? $q->where('id', (int) $category) : $q->where('slug', $category));
        }

        if ($visibility = $request->query('visibility')) {
            $query->where('visibility', $visibility);
        }

        if ($request->filled('active')) {
            $query->where('is_active', filter_var($request->query('active'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%"));
        }

        $plans = $query->orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'object' => 'list',
            'data' => $plans->map(fn (ServicePlan $plan) => $this->transform($plan))->values(),
        ]);
    }

    public function view(Request $request, ServicePlan $plan): JsonResponse
    {
        $this->authorizePlanAccess($request, AdminAcl::READ);

        return response()->json($this->transform($plan->load(['category', 'egg', 'node'])));
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorizePlanAccess($request, AdminAcl::WRITE);

        $validated = $request->validate([
            'category_id' => 'required|integer|exists:plan_categories,id',
            'egg_id' => 'nullable|integer|exists:eggs,id',
            'node_id' => 'nullable|integer|exists:nodes,id',
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150|unique:service_plans,slug',
            'description' => 'nullable|string|max:5000',
            'price_minor' => 'required|integer|min:0',
            'currency' => 'required|string|size:3',
            'billing_cycle' => ['required', Rule::in(ServicePlan::BILLING_CYCLES)],
            'cpu_limit' => 'required|integer|min:0',
            'ram_limit_mb' => 'required|integer|min:0',
            'storage_limit_mb' => 'required|integer|min:0',
            'bandwidth_limit_mb' => 'required|integer|min:0',
            'database_limit' => 'required|integer|min:0',
            'backup_limit' => 'required|integer|min:0',
            'server_limit' => 'required|integer|min:0',
            'features' => 'nullable|array',
            'allowed_gateways' => 'nullable|array',
            'allowed_gateways.*' => ['string', Rule::in(['razorpay', 'cashfree', 'manual_test_activation'])],
            'visibility' => ['required', Rule::in([ServicePlan::VISIBILITY_PUBLIC, ServicePlan::VISIBILITY_PRIVATE])],
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $plan = $this->plans->createPlan($validated);

        return response()->json($this->transform($plan->load(['category', 'egg', 'node'])), 201);
    }

    public function update(Request $request, ServicePlan $plan): JsonResponse
    {
        $this->authorizePlanAccess($request, AdminAcl::WRITE);

        $validated = $request->validate([
            'category_id' => 'sometimes|integer|exists:plan_categories,id',
            'egg_id' => 'nullable|integer|exists:eggs,id',
            'node_id' => 'nullable|integer|exists:nodes,id',
            'name' => 'sometimes|string|max:150',
            'slug' => ['sometimes', 'string', 'max:150', Rule::unique('service_plans', 'slug')->ignore($plan->id)],
            'description' => 'nullable|string|max:5000',
            'price_minor' => 'sometimes|integer|min:0',
            'currency' => 'sometimes|string|size:3',
            'billing_cycle' => ['sometimes', Rule::in(ServicePlan::BILLING_CYCLES)],
            'cpu_limit' => 'sometimes|integer|min:0',
            'ram_limit_mb' => 'sometimes|integer|min:0',
            'storage_limit_mb' => 'sometimes|integer|min:0',
            'bandwidth_limit_mb' => 'sometimes|integer|min:0',
            'database_limit' => 'sometimes|integer|min:0',
            'backup_limit' => 'sometimes|integer|min:0',
            'server_limit' => 'sometimes|integer|min:0',
            'features' => 'nullable|array',
            'visibility' => ['sometimes', Rule::in([ServicePlan::VISIBILITY_PUBLIC, ServicePlan::VISIBILITY_PRIVATE])],
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $updated = $this->plans->updatePlan($plan, $validated);

        return response()->json($this->transform($updated->load(['category', 'egg', 'node'])));
    }

    public function delete(Request $request, ServicePlan $plan): Response|JsonResponse
    {
        $this->authorizePlanAccess($request, AdminAcl::WRITE);

        try {
            $this->plans->deletePlan($plan);

            return response('', 204);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function authorizePlanAccess(Request $request, int $action): void
    {
        $apiKey = $request->user()?->currentAccessToken();
        if (!$apiKey instanceof ApiKey || !AdminAcl::check($apiKey, AdminAcl::RESOURCE_PLANS, $action)) {
            throw new AccessDeniedHttpException('This action is unauthorized.');
        }
    }

    private function transform(ServicePlan $plan): array
    {
        return [
            'object' => 'plan',
            'attributes' => [
                'id' => $plan->id,
                'name' => $plan->name,
                'slug' => $plan->slug,
                'description' => $plan->description,
                'category' => $plan->category ? [
                    'id' => $plan->category->id,
                    'name' => $plan->category->name,
                    'slug' => $plan->category->slug,
                ] : null,
                'egg_id' => $plan->egg_id,
                'node_id' => $plan->node_id,
                'price_minor' => $plan->price_minor,
                'formatted_price' => $plan->formattedPrice(),
                'currency' => $plan->currency,
                'billing_cycle' => $plan->billing_cycle,
                'resources' => $plan->resourceSnapshot(),
                'allowed_gateways' => $plan->allowed_gateways ?? [],
                'visibility' => $plan->visibility,
                'is_active' => $plan->is_active,
                'sort_order' => $plan->sort_order,
                'created_at' => optional($plan->created_at)->toIso8601String(),
                'updated_at' => optional($plan->updated_at)->toIso8601String(),
            ],
        ];
    }
}
