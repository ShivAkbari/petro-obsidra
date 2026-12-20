<?php

namespace PetroObsidra\Modules\Plans\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PetroObsidra\Modules\Api\Services\AuditLogger;
use Pterodactyl\Exceptions\Http\Connection\DaemonConnectionException;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\EggVariable;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\ServerVariable;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Servers\ServerCreationService;
use Ramsey\Uuid\Uuid;
use Throwable;

class PlanServerProvisioner
{
    public function __construct(
        private ServerCreationService $serverCreation,
        private AuditLogger $audit
    ) {
    }

    public function provisionForService(CustomerService $service, User $user, ServicePlan $plan): CustomerService
    {
        if (!$this->isEligibleForGameServer($plan)) {
            return $service;
        }

        $egg = $this->resolveEgg($plan);
        $allocation = $this->resolveAllocation($plan);

        if ($egg === null || $allocation === null) {
            $service->forceFill([
                'provisioning_status' => CustomerService::PROVISIONING_AWAITING_INFRA,
                'provisioning_error' => 'No available node allocation or egg configured for automatic server provisioning.',
            ])->save();

            return $service;
        }

        $environment = EggVariable::query()
            ->where('egg_id', $egg->id)
            ->pluck('default_value', 'env_variable')
            ->map(fn ($v) => (string) ($v ?? ''))
            ->all();

        $serverName = Str::limit($plan->name . ' #' . strtoupper(Str::random(4)), 191, '');

        $payload = [
            'name' => $serverName,
            'description' => "Provisioned from plan [{$plan->name}] ({$service->service_uuid})",
            'owner_id' => $user->id,
            'node_id' => $allocation->node_id,
            'allocation_id' => $allocation->id,
            'egg_id' => $egg->id,
            'nest_id' => $egg->nest_id,
            'memory' => (int) $plan->ram_limit_mb,
            'swap' => 0,
            'disk' => (int) $plan->storage_limit_mb,
            'io' => 500,
            'cpu' => (int) $plan->cpu_limit,
            'oom_disabled' => false,
            'database_limit' => (int) $plan->database_limit,
            'allocation_limit' => max(1, (int) $plan->server_limit),
            'backup_limit' => (int) $plan->backup_limit,
            'startup' => $egg->startup,
            'image' => $egg->docker_image ?: (array_values($egg->docker_images ?? [])[0] ?? 'ghcr.io/pterodactyl/yolks:java_17'),
            'environment' => $environment,
            'start_on_completion' => false,
        ];

        try {
            $server = $this->serverCreation->handle($payload);

            $service->forceFill([
                'server_id' => $server->id,
                'provisioning_status' => CustomerService::PROVISIONING_PROVISIONED,
                'provisioning_error' => null,
            ])->save();

            $this->audit->record(
                integrationKey: 'plans',
                action: 'server.provisioned_from_plan',
                status: 'completed',
                actorType: 'system',
                actorId: (string) $user->id,
                targetType: 'server',
                targetId: $server->uuid,
                context: ['service_uuid' => $service->service_uuid, 'plan_id' => $plan->id]
            );
        } catch (DaemonConnectionException $e) {
            if (config('petro_obsidra.plans.allow_panel_only_server', false)) {
                $server = $this->createPanelOnlyServer($payload, $environment);

                $service->forceFill([
                    'server_id' => $server->id,
                    'provisioning_status' => CustomerService::PROVISIONING_PANEL_ONLY_AWAITING_WINGS,
                    'provisioning_error' => 'Wings daemon unreachable; server registered in panel awaiting Wings sync.',
                ])->save();
            } else {
                $service->forceFill([
                    'provisioning_status' => CustomerService::PROVISIONING_AWAITING_INFRA,
                    'provisioning_error' => 'Wings daemon unreachable: ' . $e->getMessage(),
                ])->save();
            }
        } catch (Throwable $e) {
            $service->forceFill([
                'provisioning_status' => CustomerService::PROVISIONING_FAILED,
                'provisioning_error' => $e->getMessage(),
            ])->save();
        }

        return $service->refresh();
    }

    private function isEligibleForGameServer(ServicePlan $plan): bool
    {
        if ($plan->server_limit < 1 || $plan->ram_limit_mb < 1 || $plan->storage_limit_mb < 1) {
            return false;
        }

        $plan->loadMissing('category');

        return $plan->egg_id !== null || ($plan->category?->slug === 'game-hosting');
    }

    private function resolveEgg(ServicePlan $plan): ?Egg
    {
        if ($plan->egg_id !== null) {
            return Egg::query()->find($plan->egg_id);
        }

        return Egg::query()->orderBy('id')->first();
    }

    private function resolveAllocation(ServicePlan $plan): ?Allocation
    {
        $query = Allocation::query()->whereNull('server_id');
        if ($plan->node_id !== null) {
            $query->where('node_id', $plan->node_id);
        }

        return $query->orderBy('id')->first();
    }

    private function createPanelOnlyServer(array $payload, array $environment): Server
    {
        return DB::transaction(function () use ($payload, $environment) {
            $uuid = Uuid::uuid4()->toString();

            $server = new Server();
            $server->forceFill([
                'uuid' => $uuid,
                'uuidShort' => substr($uuid, 0, 8),
                'node_id' => $payload['node_id'],
                'name' => $payload['name'],
                'description' => $payload['description'],
                'skip_scripts' => false,
                'owner_id' => $payload['owner_id'],
                'memory' => $payload['memory'],
                'swap' => $payload['swap'],
                'disk' => $payload['disk'],
                'io' => $payload['io'],
                'cpu' => $payload['cpu'],
                'oom_disabled' => $payload['oom_disabled'],
                'allocation_id' => $payload['allocation_id'],
                'nest_id' => $payload['nest_id'],
                'egg_id' => $payload['egg_id'],
                'startup' => $payload['startup'],
                'image' => $payload['image'],
                'database_limit' => $payload['database_limit'],
                'allocation_limit' => $payload['allocation_limit'],
                'backup_limit' => $payload['backup_limit'],
                'status' => null,
            ]);
            $server->save();

            Allocation::query()
                ->where('id', $payload['allocation_id'])
                ->update(['server_id' => $server->id]);

            $eggVars = EggVariable::query()
                ->where('egg_id', $payload['egg_id'])
                ->get();

            foreach ($eggVars as $var) {
                ServerVariable::create([
                    'server_id' => $server->id,
                    'variable_id' => $var->id,
                    'variable_value' => $environment[$var->env_variable] ?? (string) ($var->default_value ?? ''),
                ]);
            }

            return $server;
        });
    }
}
