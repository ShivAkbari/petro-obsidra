<?php

namespace PetroObsidra\Integrations\Cashfree;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\RequestException;
use PetroObsidra\Integrations\Cashfree\Contracts\CashfreeIntegrationInterface;
use Pterodactyl\Models\PetroObsidra\IntegrationConfiguration;
use RuntimeException;

class CashfreeGatewayService implements CashfreeIntegrationInterface
{
    public const INTEGRATION_KEY = 'cashfree';

    public function __construct(private ClientInterface $http)
    {
    }

    public function isConfigured(): bool
    {
        $record = IntegrationConfiguration::query()->where('integration_key', self::INTEGRATION_KEY)->first();
        if ($record === null || !$record->is_enabled) {
            return false;
        }

        $cfg = $record->getConfig();

        return !empty($cfg['app_id']) && !empty($cfg['secret_key']);
    }

    public function createOrder(string $orderId, int $amountMinor, string $currency, array $customer): array
    {
        $record = IntegrationConfiguration::query()->where('integration_key', self::INTEGRATION_KEY)->first();
        if ($record === null || !$record->is_enabled) {
            throw new RuntimeException('Cashfree gateway is not enabled.');
        }

        $cfg = $record->getConfig();
        $appId = (string) ($cfg['app_id'] ?? '');
        $secretKey = (string) ($cfg['secret_key'] ?? '');
        if ($appId === '' || $secretKey === '') {
            throw new RuntimeException('Cashfree credentials are missing.');
        }

        $env = ($record->public_settings['environment'] ?? 'sandbox') === 'production'
            ? 'https://api.cashfree.com/pg/orders'
            : 'https://sandbox.cashfree.com/pg/orders';

        try {
            $res = $this->http->request('POST', $env, [
                'headers' => [
                    'x-client-id' => $appId,
                    'x-client-secret' => $secretKey,
                    'x-api-version' => '2023-08-01',
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'order_id' => $orderId,
                    'order_amount' => round($amountMinor / 100, 2),
                    'order_currency' => strtoupper($currency),
                    'customer_details' => [
                        'customer_id' => (string) ($customer['id'] ?? 'cust'),
                        'customer_email' => (string) ($customer['email'] ?? ''),
                        'customer_phone' => (string) ($customer['phone'] ?? '9999999999'),
                        'customer_name' => (string) ($customer['name'] ?? 'Customer'),
                    ],
                ],
                'timeout' => 15,
            ]);
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
            $decoded = json_decode($body, true);
            $desc = $decoded['message'] ?? $e->getMessage();

            throw new RuntimeException('Cashfree: ' . $desc, 0, $e);
        }

        return json_decode((string) $res->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    public function verifyWebhookSignature(string $rawBody, string $timestamp, string $signature): bool
    {
        $record = IntegrationConfiguration::query()->where('integration_key', self::INTEGRATION_KEY)->first();
        if ($record === null || !$record->is_enabled || $signature === '' || $timestamp === '') {
            return false;
        }

        $secretKey = (string) ($record->getConfig()['secret_key'] ?? '');
        if ($secretKey === '') {
            return false;
        }

        $expected = base64_encode(hash_hmac('sha256', $timestamp . $rawBody, $secretKey, true));

        return hash_equals($expected, $signature);
    }
}
