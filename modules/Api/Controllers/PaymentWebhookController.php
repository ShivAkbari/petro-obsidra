<?php

namespace PetroObsidra\Modules\Api\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use PetroObsidra\Integrations\Cashfree\CashfreeGatewayService;
use PetroObsidra\Integrations\Razorpay\Contracts\RazorpayIntegrationInterface;
use PetroObsidra\Modules\Api\Services\AuditLogger;
use PetroObsidra\Modules\Api\Services\WebhookProcessor;

class PaymentWebhookController extends Controller
{
    public function razorpay(
        Request $request,
        RazorpayIntegrationInterface $verifier,
        WebhookProcessor $processor,
        AuditLogger $audit
    ): JsonResponse {
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (!$verifier->verifyWebhookSignature($rawBody, $signature)) {
            $audit->record('razorpay', 'webhook.rejected', 'denied', 'webhook', null, null, null, $request->ip());

            return response()->json(['error' => 'Invalid Razorpay webhook signature.'], 401);
        }

        $payload = json_decode($rawBody, true) ?: [];
        $eventType = (string) ($payload['event'] ?? 'razorpay.event');
        $idempotencyKey = (string) ($request->header('X-Razorpay-Event-Id') ?: sha1($rawBody));

        $event = $processor->ingest('razorpay', $eventType, $idempotencyKey, $payload);

        return response()->json(['status' => 'accepted', 'event_uuid' => $event->event_uuid], 202);
    }

    public function cashfree(
        Request $request,
        CashfreeGatewayService $cashfree,
        WebhookProcessor $processor,
        AuditLogger $audit
    ): JsonResponse {
        $rawBody = $request->getContent();
        $timestamp = (string) $request->header('x-webhook-timestamp', '');
        $signature = (string) $request->header('x-webhook-signature', '');

        if (!$cashfree->verifyWebhookSignature($rawBody, $timestamp, $signature)) {
            $audit->record('cashfree', 'webhook.rejected', 'denied', 'webhook', null, null, null, $request->ip());

            return response()->json(['error' => 'Invalid Cashfree webhook signature.'], 401);
        }

        $payload = json_decode($rawBody, true) ?: [];
        $eventType = (string) ($payload['type'] ?? 'cashfree.event');
        $idempotencyKey = sha1($timestamp . '.' . $rawBody);

        $event = $processor->ingest('cashfree', $eventType, $idempotencyKey, $payload);

        return response()->json(['status' => 'accepted', 'event_uuid' => $event->event_uuid], 202);
    }
}
