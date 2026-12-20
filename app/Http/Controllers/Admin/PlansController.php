<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PetroObsidra\Modules\Plans\Services\PaymentGatewayManager;
use PetroObsidra\Modules\Plans\Services\PlanManagementService;
use Prologue\Alerts\Facades\Alert;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\PetroObsidra\PlanCategory;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Throwable;

class PlansController extends Controller
{
    public function __construct(
        private PlanManagementService $plans,
        private PaymentGatewayManager $gateways
    ) {
    }

    public function index(Request $request): View
    {
        $query = ServicePlan::query()
            ->with('category')
            ->withCount(['purchases as completed_purchases_count' => function ($q) {
                $q->where('status', 'completed');
            }]);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', (int) $categoryId);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        if ($visibility = $request->query('visibility')) {
            $query->where('visibility', $visibility);
        }

        return view('admin.plans.index', [
            'plans' => $query->orderBy('sort_order')->orderByDesc('id')->paginate(20)->withQueryString(),
            'categories' => PlanCategory::query()->orderBy('sort_order')->get(),
            'stats' => $this->plans->getAdminStats(),
        ]);
    }

    public function create(): View
    {
        return view('admin.plans.new', [
            'categories' => PlanCategory::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'eggs' => Egg::query()->with('nest')->orderBy('name')->get(),
            'nodes' => Node::query()->orderBy('name')->get(),
            'billingCycles' => ServicePlan::BILLING_CYCLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePlan($request);
        $plan = $this->plans->createPlan($validated);

        Alert::success("Plan [{$plan->name}] has been created.")->flash();

        return redirect()->route('admin.plans.edit', $plan->id);
    }

    public function edit(ServicePlan $plan): View
    {
        return view('admin.plans.edit', [
            'plan' => $plan->load('category'),
            'categories' => PlanCategory::query()->orderBy('sort_order')->get(),
            'eggs' => Egg::query()->with('nest')->orderBy('name')->get(),
            'nodes' => Node::query()->orderBy('name')->get(),
            'billingCycles' => ServicePlan::BILLING_CYCLES,
        ]);
    }

    public function update(Request $request, ServicePlan $plan): RedirectResponse
    {
        $validated = $this->validatePlan($request, $plan);
        $this->plans->updatePlan($plan, $validated);

        Alert::success("Plan [{$plan->name}] has been updated.")->flash();

        return redirect()->route('admin.plans.edit', $plan->id);
    }

    public function toggle(ServicePlan $plan): RedirectResponse
    {
        $updated = $this->plans->toggleActive($plan);
        $state = $updated->is_active ? 'activated' : 'deactivated';

        Alert::success("Plan [{$updated->name}] has been {$state}.")->flash();

        return redirect()->route('admin.plans.index');
    }

    public function destroy(ServicePlan $plan): RedirectResponse
    {
        try {
            $name = $plan->name;
            $this->plans->deletePlan($plan);
            Alert::success("Plan [{$name}] has been deleted.")->flash();
        } catch (Throwable $e) {
            Alert::danger($e->getMessage())->flash();
        }

        return redirect()->route('admin.plans.index');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:plan_categories,slug',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:64',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category = $this->plans->createCategory($validated);
        Alert::success("Category [{$category->name}] created.")->flash();

        return redirect()->route('admin.plans.index');
    }

    public function gateways(): View
    {
        return view('admin.plans.gateways', [
            'gateways' => $this->gateways->getSafeAdminSummary(),
        ]);
    }

    public function saveGateway(Request $request, string $gateway): RedirectResponse
    {
        if (!array_key_exists($gateway, PaymentGatewayManager::GATEWAYS)) {
            abort(404);
        }

        if ($gateway === 'razorpay') {
            $validated = $request->validate([
                'is_enabled' => 'sometimes|boolean',
                'key_id' => 'nullable|string|max:255',
                'key_secret' => 'nullable|string|max:255',
                'webhook_secret' => 'nullable|string|max:255',
            ]);

            $this->gateways->saveGatewayConfig(
                gatewayKey: 'razorpay',
                isEnabled: (bool) ($validated['is_enabled'] ?? false),
                secrets: [
                    'key_id' => $validated['key_id'] ?? '',
                    'key_secret' => $validated['key_secret'] ?? '',
                    'webhook_secret' => $validated['webhook_secret'] ?? '',
                ]
            );
        } else {
            $validated = $request->validate([
                'is_enabled' => 'sometimes|boolean',
                'environment' => ['required', Rule::in(['sandbox', 'production'])],
                'app_id' => 'nullable|string|max:255',
                'secret_key' => 'nullable|string|max:255',
            ]);

            $this->gateways->saveGatewayConfig(
                gatewayKey: 'cashfree',
                isEnabled: (bool) ($validated['is_enabled'] ?? false),
                secrets: [
                    'app_id' => $validated['app_id'] ?? '',
                    'secret_key' => $validated['secret_key'] ?? '',
                ],
                publicSettings: [
                    'environment' => $validated['environment'],
                ]
            );
        }

        Alert::success(PaymentGatewayManager::GATEWAYS[$gateway] . ' credentials saved and encrypted.')->flash();

        return redirect()->route('admin.plans.gateways');
    }

    private function validatePlan(Request $request, ?ServicePlan $plan = null): array
    {
        return $request->validate([
            'category_id' => 'required|integer|exists:plan_categories,id',
            'egg_id' => 'nullable|integer|exists:eggs,id',
            'node_id' => 'nullable|integer|exists:nodes,id',
            'name' => 'required|string|max:150',
            'slug' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('service_plans', 'slug')->ignore($plan?->id),
            ],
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
            'features' => 'nullable|string|max:5000',
            'allowed_gateways' => 'required|array|min:1',
            'allowed_gateways.*' => ['string', Rule::in(['razorpay', 'cashfree', 'manual_test_activation'])],
            'visibility' => ['required', Rule::in([ServicePlan::VISIBILITY_PUBLIC, ServicePlan::VISIBILITY_PRIVATE])],
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }
}
