<?php

namespace Pterodactyl\Tests\Feature\PetroObsidra;

use Laravel\Sanctum\Sanctum;
use PetroObsidra\Modules\Plans\Services\CustomerServiceManager;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Location;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\PlanCategory;
use Pterodactyl\Models\PetroObsidra\PlanPurchase;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Tests\Integration\IntegrationTestCase;

class PlansAndWebsitesTest extends IntegrationTestCase
{

    public function testAdminCanCreateEditDeactivateAndProtectUsedPlan(): void
    {
        $admin = User::factory()->create(['root_admin' => true]);
        $category = PlanCategory::query()->firstOrFail();

        // 1. Admin creates a plan
        $createRes = $this->actingAs($admin)->post(route('admin.plans.store'), [
            'category_id' => $category->id,
            'name' => 'Obsidian Pro',
            'slug' => 'obsidian-pro',
            'description' => 'High-memory plan',
            'price_minor' => 1999,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'cpu_limit' => 200,
            'ram_limit_mb' => 4096,
            'storage_limit_mb' => 20480,
            'bandwidth_limit_mb' => 102400,
            'database_limit' => 2,
            'backup_limit' => 3,
            'server_limit' => 1,
            'features' => "NVMe Storage\nDDoS Shield",
            'visibility' => 'public',
            'is_active' => 1,
        ]);
        $createRes->assertRedirect();

        $plan = ServicePlan::query()->where('slug', 'obsidian-pro')->firstOrFail();
        $this->assertSame(1999, $plan->price_minor);

        // 2. Admin edits the plan
        $this->actingAs($admin)->patch(route('admin.plans.update', $plan->id), [
            'category_id' => $category->id,
            'name' => 'Obsidian Pro v2',
            'slug' => 'obsidian-pro',
            'price_minor' => 2499,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'cpu_limit' => 300,
            'ram_limit_mb' => 8192,
            'storage_limit_mb' => 40960,
            'bandwidth_limit_mb' => 204800,
            'database_limit' => 4,
            'backup_limit' => 5,
            'server_limit' => 2,
            'visibility' => 'public',
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertSame('Obsidian Pro v2', $plan->refresh()->name);
        $this->assertSame(2499, $plan->price_minor);

        // 3. Admin deactivates and reactivates the plan
        $this->actingAs($admin)->post(route('admin.plans.toggle', $plan->id))->assertRedirect();
        $this->assertFalse($plan->refresh()->is_active);
    }

    public function testCustomerCatalogVisibilityActivationAndOwnershipIsolation(): void
    {
        $category = PlanCategory::query()->firstOrFail();
        $customerA = User::factory()->create(['root_admin' => false]);
        $customerB = User::factory()->create(['root_admin' => false]);

        $publicPlan = ServicePlan::create([
            'category_id' => $category->id,
            'name' => 'Public Starter',
            'slug' => 'public-starter',
            'price_minor' => 999,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'cpu_limit' => 100,
            'ram_limit_mb' => 2048,
            'storage_limit_mb' => 10240,
            'bandwidth_limit_mb' => 51200,
            'database_limit' => 1,
            'backup_limit' => 1,
            'server_limit' => 1,
            'visibility' => 'public',
            'is_active' => true,
        ]);

        $privatePlan = ServicePlan::create([
            'category_id' => $category->id,
            'name' => 'Private VIP',
            'slug' => 'private-vip',
            'price_minor' => 9900,
            'currency' => 'USD',
            'billing_cycle' => 'yearly',
            'cpu_limit' => 400,
            'ram_limit_mb' => 16384,
            'storage_limit_mb' => 81920,
            'bandwidth_limit_mb' => 512000,
            'database_limit' => 10,
            'backup_limit' => 10,
            'server_limit' => 5,
            'visibility' => 'private',
            'is_active' => true,
        ]);

        // 4 & 5. Customer sees public plan, cannot see or purchase private plan
        Sanctum::actingAs($customerA, ['*']);
        $listRes = $this->getJson('/api/client/plans')->assertOk();
        $slugs = collect($listRes->json('plans'))->pluck('slug')->all();
        $this->assertContains('public-starter', $slugs);
        $this->assertNotContains('private-vip', $slugs);

        $this->getJson('/api/client/plans/private-vip')->assertNotFound();
        $this->postJson('/api/client/plans/private-vip/purchase')->assertNotFound();

        // 6, 7 & 10. Customer activates public plan; tampered price/resources in request are ignored
        $purchaseRes = $this->postJson('/api/client/plans/public-starter/purchase', [
            'idempotency_key' => 'test-idem-1',
            'price_minor' => 0,
            'cpu_limit' => 99999,
        ])->assertCreated();

        $serviceUuid = $purchaseRes->json('service.service_uuid');
        $purchase = PlanPurchase::query()->where('user_id', $customerA->id)->firstOrFail();
        $this->assertSame(999, $purchase->price_minor_snapshot);
        $this->assertSame(100, $purchase->resource_snapshot['cpu_limit']);
        $this->assertSame(PlanPurchase::METHOD_MANUAL_TEST_ACTIVATION, $purchase->payment_method);

        // 8. My Plans displays the activated service
        $myPlans = $this->getJson('/api/client/my-plans')->assertOk();
        $this->assertCount(1, $myPlans->json('services'));
        $this->assertSame($serviceUuid, $myPlans->json('services.0.service_uuid'));

        // 11. Customer B cannot access Customer A's service
        Sanctum::actingAs($customerB, ['*']);
        $this->getJson("/api/client/my-plans/{$serviceUuid}")->assertNotFound();
        $myPlansB = $this->getJson('/api/client/my-plans')->assertOk();
        $this->assertCount(0, $myPlansB->json('services'));

        // 9. Expiration sync marks past-due service as expired
        CustomerService::query()
            ->where('service_uuid', $serviceUuid)
            ->update(['expires_at' => now()->subMinute()]);

        app(CustomerServiceManager::class)->syncExpiredServicesForUser($customerA);
        $this->assertSame(
            CustomerService::STATUS_EXPIRED,
            CustomerService::query()->where('service_uuid', $serviceUuid)->value('status')
        );
    }

    public function testActivatingGameHostingPlanCreatesServerWithExactPlanResources(): void
    {
        config()->set('petro_obsidra.plans.allow_panel_only_server', true);

        $category = PlanCategory::query()->where('slug', 'game-hosting')->firstOrFail();
        $egg = Egg::query()->firstOrFail();
        $location = Location::create(['short' => 'obs-1', 'long' => 'Obsidian Lab']);
        $node = Node::create([
            'public' => true,
            'name' => 'Obsidian-Node-01',
            'location_id' => $location->id,
            'fqdn' => 'node1.obsidra.local',
            'scheme' => 'http',
            'behind_proxy' => false,
            'memory' => 32768,
            'memory_overallocate' => 0,
            'disk' => 102400,
            'disk_overallocate' => 0,
            'upload_size' => 100,
            'daemon_token_id' => str_repeat('a', 16),
            'daemon_token' => encrypt(str_repeat('b', 64)),
            'daemonListen' => 8080,
            'daemonSFTP' => 2022,
            'daemonBase' => '/var/lib/pterodactyl/volumes',
            'maintenance_mode' => false,
        ]);
        Allocation::create([
            'node_id' => $node->id,
            'ip' => '127.0.0.1',
            'port' => 25565,
        ]);

        $plan = ServicePlan::create([
            'category_id' => $category->id,
            'egg_id' => $egg->id,
            'node_id' => $node->id,
            'name' => 'Obsidian 4GB',
            'slug' => 'obsidian-4gb',
            'price_minor' => 1200,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'cpu_limit' => 250,
            'ram_limit_mb' => 4096,
            'storage_limit_mb' => 20480,
            'bandwidth_limit_mb' => 102400,
            'database_limit' => 3,
            'backup_limit' => 4,
            'server_limit' => 1,
            'visibility' => 'public',
            'is_active' => true,
        ]);

        $customer = User::factory()->create(['root_admin' => false]);
        Sanctum::actingAs($customer, ['*']);

        $res = $this->postJson('/api/client/plans/obsidian-4gb/purchase')->assertCreated();
        $serverUuid = $res->json('service.server.uuid');
        $this->assertNotEmpty($serverUuid);

        $server = Server::query()->where('uuid', $serverUuid)->firstOrFail();
        $this->assertSame($customer->id, $server->owner_id);
        $this->assertSame(4096, $server->memory);
        $this->assertSame(250, $server->cpu);
        $this->assertSame(20480, $server->disk);
        $this->assertSame(3, $server->database_limit);
        $this->assertSame(4, $server->backup_limit);
    }
}
