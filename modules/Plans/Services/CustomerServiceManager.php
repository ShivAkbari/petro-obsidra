<?php

namespace PetroObsidra\Modules\Plans\Services;

use Illuminate\Database\Eloquent\Collection;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Models\User;

class CustomerServiceManager
{
    public function syncExpiredServicesForUser(User $user): int
    {
        return CustomerService::query()
            ->where('user_id', $user->id)
            ->where('status', CustomerService::STATUS_ACTIVE)
            ->where('billing_cycle', '!=', ServicePlan::CYCLE_ONE_TIME)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => CustomerService::STATUS_EXPIRED]);
    }

    public function listForUser(User $user): Collection
    {
        $this->syncExpiredServicesForUser($user);

        return CustomerService::query()
            ->with([
                'category:id,name,slug,icon',
                'plan:id,name,slug,description,price_minor,currency',
                'purchase:id,purchase_uuid,payment_method,price_minor_snapshot,currency_snapshot',
                'server:id,uuid,uuidShort,name',
            ])
            ->where('user_id', $user->id)
            ->orderByDesc('activated_at')
            ->get();
    }

    public function findForUserOrFail(User $user, string $serviceUuid): CustomerService
    {
        $this->syncExpiredServicesForUser($user);

        return CustomerService::query()
            ->with([
                'category:id,name,slug,icon',
                'plan:id,name,slug,description,price_minor,currency',
                'purchase:id,purchase_uuid,payment_method,price_minor_snapshot,currency_snapshot',
                'server:id,uuid,uuidShort,name',
            ])
            ->where('user_id', $user->id)
            ->where('service_uuid', $serviceUuid)
            ->firstOrFail();
    }
}
