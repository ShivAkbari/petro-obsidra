<?php

namespace PetroObsidra\Modules\Plans\Services;

use PetroObsidra\Integrations\Cashfree\CashfreeGatewayService;
use PetroObsidra\Integrations\Razorpay\RazorpayGatewayService;
use Pterodactyl\Models\PetroObsidra\IntegrationConfiguration;

class PaymentGatewayManager
{
    public const GATEWAYS = [
        RazorpayGatewayService::INTEGRATION_KEY => 'Razorpay',
        CashfreeGatewayService::INTEGRATION_KEY => 'Cashfree',
    ];

    /**
     * Save encrypted gateway credentials without ever exposing raw secrets.
     * Blank secret inputs preserve previously encrypted values.
     */
    public function saveGatewayConfig(string $gatewayKey, bool $isEnabled, array $secrets, array $publicSettings = []): IntegrationConfiguration
    {
        $record = IntegrationConfiguration::query()->firstOrNew([
            'integration_key' => $gatewayKey,
        ]);

        $record->display_name = self::GATEWAYS[$gatewayKey] ?? ucfirst($gatewayKey);
        $record->is_enabled = $isEnabled;
        $record->public_settings = array_merge($record->public_settings ?? [], $publicSettings);

        $existing = $record->exists ? $record->getConfig() : [];
        foreach ($secrets as $k => $v) {
            if (is_string($v) && trim($v) !== '') {
                $existing[$k] = trim($v);
            }
        }

        $record->setConfig($existing);
        $record->last_verified_at = now();
        $record->save();

        // Only one payment gateway may be active at a time
        if ($isEnabled) {
            IntegrationConfiguration::query()
                ->whereIn('integration_key', array_keys(self::GATEWAYS))
                ->where('integration_key', '!=', $gatewayKey)
                ->update(['is_enabled' => false]);
        }

        return $record;
    }

    /**
     * Return safe, non-secret status summary for Admin UI.
     * Raw API keys/secrets are NEVER returned.
     */
    public function getSafeAdminSummary(): array
    {
        $records = IntegrationConfiguration::query()
            ->whereIn('integration_key', array_keys(self::GATEWAYS))
            ->get()
            ->keyBy('integration_key');

        $rzp = $records->get(RazorpayGatewayService::INTEGRATION_KEY);
        $rzpCfg = $rzp ? $rzp->getConfig() : [];

        $cf = $records->get(CashfreeGatewayService::INTEGRATION_KEY);
        $cfCfg = $cf ? $cf->getConfig() : [];

        return [
            'razorpay' => [
                'is_enabled' => (bool) ($rzp?->is_enabled ?? false),
                'has_key_id' => !empty($rzpCfg['key_id']),
                'has_key_secret' => !empty($rzpCfg['key_secret']),
                'has_webhook_secret' => !empty($rzpCfg['webhook_secret']),
                'key_id_masked' => $this->mask((string) ($rzpCfg['key_id'] ?? '')),
                'updated_at' => optional($rzp?->updated_at)->toDateTimeString(),
            ],
            'cashfree' => [
                'is_enabled' => (bool) ($cf?->is_enabled ?? false),
                'environment' => $cf?->public_settings['environment'] ?? 'sandbox',
                'has_app_id' => !empty($cfCfg['app_id']),
                'has_secret_key' => !empty($cfCfg['secret_key']),
                'app_id_masked' => $this->mask((string) ($cfCfg['app_id'] ?? '')),
                'updated_at' => optional($cf?->updated_at)->toDateTimeString(),
            ],
        ];
    }

    public function getEnabledCustomerGateways(): array
    {
        $summary = $this->getSafeAdminSummary();
        $enabled = [];

        if ($summary['razorpay']['is_enabled'] && $summary['razorpay']['has_key_id'] && $summary['razorpay']['has_key_secret']) {
            $enabled[] = ['key' => 'razorpay', 'name' => 'Razorpay'];
        }
        if ($summary['cashfree']['is_enabled'] && $summary['cashfree']['has_app_id'] && $summary['cashfree']['has_secret_key']) {
            $enabled[] = ['key' => 'cashfree', 'name' => 'Cashfree'];
        }

        return $enabled;
    }

    public function getActiveGateway(): ?array
    {
        $enabled = $this->getEnabledCustomerGateways();

        return $enabled[0] ?? null;
    }

    private function mask(string $value): ?string
    {
        if ($value === '') {
            return null;
        }
        $len = strlen($value);
        if ($len <= 6) {
            return str_repeat('*', $len);
        }

        return substr($value, 0, 4) . str_repeat('*', max(4, $len - 8)) . substr($value, -4);
    }
}
