<?php

namespace Pterodactyl\Tests\Unit\PetroObsidra;

use Carbon\CarbonImmutable;
use Pterodactyl\Models\PetroObsidra\CustomerService;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Tests\TestCase;

class PlansModuleTest extends TestCase
{
    public function testExpirationCalculationForAllBillingCycles(): void
    {
        $activatedAt = CarbonImmutable::parse('2026-01-15 12:00:00');

        $this->assertNull(CustomerService::calculateExpiresAt(ServicePlan::CYCLE_ONE_TIME, $activatedAt));
        $this->assertSame('2026-01-16 12:00:00', CustomerService::calculateExpiresAt(ServicePlan::CYCLE_DAILY, $activatedAt)?->toDateTimeString());
        $this->assertSame('2026-01-22 12:00:00', CustomerService::calculateExpiresAt(ServicePlan::CYCLE_WEEKLY, $activatedAt)?->toDateTimeString());
        $this->assertSame('2026-02-15 12:00:00', CustomerService::calculateExpiresAt(ServicePlan::CYCLE_MONTHLY, $activatedAt)?->toDateTimeString());
        $this->assertSame('2027-01-15 12:00:00', CustomerService::calculateExpiresAt(ServicePlan::CYCLE_YEARLY, $activatedAt)?->toDateTimeString());
    }

    public function testOneTimeServiceNeverExpires(): void
    {
        $service = new CustomerService([
            'billing_cycle' => ServicePlan::CYCLE_ONE_TIME,
            'expires_at' => null,
        ]);

        $this->assertFalse($service->isExpired());
    }

    public function testPastDueMonthlyServiceIsExpired(): void
    {
        $service = new CustomerService([
            'billing_cycle' => ServicePlan::CYCLE_MONTHLY,
            'expires_at' => now()->subDay(),
        ]);

        $this->assertTrue($service->isExpired());
    }
}
