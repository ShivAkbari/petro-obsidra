<?php

namespace Pterodactyl\Http\Controllers\Api\Client;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PetroObsidra\Integrations\Cashfree\CashfreeGatewayService;
use PetroObsidra\Integrations\Razorpay\RazorpayGatewayService;
use PetroObsidra\Modules\Plans\Services\CustomerServiceManager;
use PetroObsidra\Modules\Plans\Services\PaymentGatewayManager;
use PetroObsidra\Modules\Plans\Services\PlanPurchaseService;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\PlanCategory;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use RuntimeException;

class PlansController extends ClientApiController
{
    public function __construct(
        private PlanPurchaseService $purchases,
        private CustomerServiceManager $customerServices,
        private PaymentGatewayManager $gateways,
        private RazorpayGatewayService $razorpay,
        private CashfreeGatewayService $cashfree
    ) {
        parent::__construct();
    }

    public function index(Request $request): JsonResponse
    {
        $categories = PlanCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'description', 'icon']);

        $query = ServicePlan::query()
            ->with('category:id,name,slug,icon')
            ->visibleToCustomer();

        if ($category = trim((string) $request->query('category', ''))) {
            $query->whereHas('category', function ($q) use ($category) {
                if (ctype_digit($category)) {
                    $q->where('id', (int) $category);
                } else {
                    $q->where('slug', $category);
                }
            });
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $plans = $query->orderBy('sort_order')->orderBy('price_minor')->get();

        return response()->json([
            'categories' => $categories,
            'plans' => $plans->map(fn (ServicePlan $plan) => $this->transformPlan($plan))->values(),
            'payment_gateways' => $this->gateways->getEnabledCustomerGateways(),
        ]);
    }

    public function checkout(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'gateway' => 'required|string|in:razorpay,cashfree',
        ]);

        $plan = ServicePlan::query()
            ->visibleToCustomer()
            ->where('slug', $slug)
            ->firstOrFail();

        $receipt = 'petro_' . Str::uuid();
        if ($validated['gateway'] === 'razorpay') {
            $order = $this->razorpay->createOrder($receipt, (int) $plan->price_minor, $plan->currency);

            return response()->json([
                'gateway' => 'razorpay',
                'order_id' => $order['id'] ?? null,
                'amount_minor' => $plan->price_minor,
                'currency' => $plan->currency,
            ]);
        }

        $user = $request->user();
        $order = $this->cashfree->createOrder($receipt, (int) $plan->price_minor, $plan->currency, [
            'id' => (string) $user->id,
            'email' => $user->email,
            'name' => trim(($user->name_first ?? '') . ' ' . ($user->name_last ?? '')) ?: $user->username,
        ]);

        return response()->json([
            'gateway' => 'cashfree',
            'order_id' => $order['order_id'] ?? $receipt,
            'payment_session_id' => $order['payment_session_id'] ?? null,
            'amount_minor' => $plan->price_minor,
            'currency' => $plan->currency,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $plan = ServicePlan::query()
            ->with('category:id,name,slug,icon')
            ->visibleToCustomer()
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'plan' => $this->transformPlan($plan),
        ]);
    }

    public function purchase(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'idempotency_key' => 'nullable|string|max:128',
        ]);

        $plan = ServicePlan::query()
            ->with('category:id,name,slug,icon')
            ->visibleToCustomer()
            ->where('slug', $slug)
            ->firstOrFail();

        try {
            $result = $this->purchases->activateDirectForCustomer(
                user: $request->user(),
                plan: $plan,
                idempotencyKey: $validated['idempotency_key'] ?? null,
                allowPrivate: false
            );
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Plan activated successfully.',
            'deduplicated' => $result['deduplicated'],
            'purchase' => [
                'purchase_uuid' => $result['purchase']->purchase_uuid,
                'payment_method' => $result['purchase']->payment_method,
                'price_minor' => $result['purchase']->price_minor_snapshot,
                'currency' => $result['purchase']->currency_snapshot,
                'billing_cycle' => $result['purchase']->billing_cycle_snapshot,
                'activated_at' => optional($result['purchase']->activated_at)->toIso8601String(),
            ],
            'service' => $this->transformCustomerService($result['service']->load(['category', 'purchase', 'server'])),
        ], $result['deduplicated'] ? 200 : 201);
    }

    public function myPlans(Request $request): JsonResponse
    {
        $services = $this->customerServices->listForUser($request->user());

        return response()->json([
            'services' => $services->map(fn (CustomerService $service) => $this->transformCustomerService($service))->values(),
        ]);
    }

    public function myPlanDetail(Request $request, string $serviceUuid): JsonResponse
    {
        $service = $this->customerServices->findForUserOrFail($request->user(), $serviceUuid);

        return response()->json([
            'service' => $this->transformCustomerService($service),
        ]);
    }

    private function transformPlan(ServicePlan $plan): array
    {
        return [
            'id' => $plan->id,
            'name' => $plan->name,
            'slug' => $plan->slug,
            'description' => $plan->description,
            'category' => $plan->category ? [
                'id' => $plan->category->id,
                'name' => $plan->category->name,
                'slug' => $plan->category->slug,
                'icon' => $plan->category->icon,
            ] : null,
            'price_minor' => $plan->price_minor,
            'formatted_price' => $plan->formattedPrice(),
            'currency' => $plan->currency,
            'billing_cycle' => $plan->billing_cycle,
            'resources' => $plan->resourceSnapshot(),
        ];
    }

    private function transformCustomerService(CustomerService $service): array
    {
        return [
            'service_uuid' => $service->service_uuid,
            'plan_name' => $service->plan_name,
            'category' => $service->category ? [
                'id' => $service->category->id,
                'name' => $service->category->name,
                'slug' => $service->category->slug,
                'icon' => $service->category->icon,
            ] : null,
            'billing_cycle' => $service->billing_cycle,
            'status' => $service->status,
            'provisioning_status' => $service->provisioning_status,
            'provisioning_error' => $service->provisioning_error,
            'server' => $service->server ? [
                'uuid' => $service->server->uuid,
                'uuid_short' => $service->server->uuidShort,
                'name' => $service->server->name,
            ] : null,
            'resource_limits' => $service->resource_limits,
            'activated_at' => optional($service->activated_at)->toIso8601String(),
            'expires_at' => optional($service->expires_at)->toIso8601String(),
            'purchase' => $service->purchase ? [
                'purchase_uuid' => $service->purchase->purchase_uuid,
                'payment_method' => $service->purchase->payment_method,
                'price_minor' => $service->purchase->price_minor_snapshot,
                'currency' => $service->purchase->currency_snapshot,
            ] : null,
        ];
    }
}
