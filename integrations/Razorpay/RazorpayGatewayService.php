<?php

namespace PetroObsidra\Integrations\Razorpay;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\RequestException;
use Pterodactyl\Models\PetroObsidra\IntegrationConfiguration;
use RuntimeException;

class RazorpayGatewayService
{
    public const INTEGRATION_KEY = 'razorpay';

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

        return !empty($cfg['key_id']) && !empty($cfg['key_secret']);
    }

    public function createOrder(string $receipt, int $amountMinor, string $currency): array
    {
        $record = IntegrationConfiguration::query()->where('integration_key', self::INTEGRATION_KEY)->first();
        if ($record === null || !$record->is_enabled) {
            throw new RuntimeException('Razorpay gateway is not enabled.');
        }

        $cfg = $record->getConfig();
        $keyId = (string) ($cfg['key_id'] ?? '');
        $keySecret = (string) ($cfg['key_secret'] ?? '');
        if ($keyId === '' || $keySecret === '') {
            throw new RuntimeException('Razorpay credentials are missing.');
        }

        try {
            $res = $this->http->request('POST', 'https://api.razorpay.com/v1/orders', [
                'auth' => [$keyId, $keySecret],
                'json' => [
                    'amount' => $amountMinor,
                    'currency' => strtoupper($currency),
                    'receipt' => $receipt,
                ],
                'timeout' => 15,
            ]);
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
            $decoded = json_decode($body, true);
            $desc = $decoded['error']['description'] ?? $e->getMessage();

            throw new RuntimeException('Razorpay: ' . $desc, 0, $e);
        }

        $data = json_decode((string) $res->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $data['key_id'] = $keyId;

        return $data;
    }

    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $record = IntegrationConfiguration::query()->where('integration_key', self::INTEGRATION_KEY)->first();
        if ($record === null || !$record->is_enabled || $signature === '') {
            return false;
        }

        $keySecret = (string) ($record->getConfig()['key_secret'] ?? '');
        if ($keySecret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);

        return hash_equals($expected, $signature);
    }
}
