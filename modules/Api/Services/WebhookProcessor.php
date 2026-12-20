<?php

namespace PetroObsidra\Modules\Api\Services;

use Illuminate\Support\Str;
use Pterodactyl\Models\PetroObsidra\WebhookEvent;
use Throwable;

class WebhookProcessor
{
    public function __construct(private AuditLogger $audit)
    {
    }

    /**
     * Ingest a webhook idempotently. Duplicate idempotency keys return the existing event.
     */
    public function ingest(string $source, string $eventType, string $idempotencyKey, array $payload): WebhookEvent
    {
        $existing = WebhookEvent::query()->where('idempotency_key', $idempotencyKey)->first();
        if ($existing !== null) {
            return $existing;
        }

        $event = WebhookEvent::create([
            'event_uuid' => (string) Str::uuid(),
            'source' => $source,
            'event_type' => $eventType,
            'idempotency_key' => $idempotencyKey,
            'payload' => $payload,
            'status' => WebhookEvent::STATUS_PENDING,
            'attempts' => 0,
            'max_attempts' => (int) config('petro_obsidra.integration_api.max_webhook_retries', 5),
        ]);

        $this->audit->record(
            integrationKey: $source,
            action: 'webhook.ingested',
            status: 'accepted',
            actorType: 'webhook',
            targetType: 'webhook_event',
            targetId: $event->event_uuid,
            context: ['event_type' => $eventType]
        );

        return $event;
    }

    /**
     * Execute a handler against a webhook event with exponential backoff retry tracking.
     */
    public function process(WebhookEvent $event, callable $handler): WebhookEvent
    {
        if ($event->status === WebhookEvent::STATUS_PROCESSED) {
            return $event;
        }

        $event->attempts += 1;

        try {
            $handler($event);

            $event->forceFill([
                'status' => WebhookEvent::STATUS_PROCESSED,
                'processed_at' => now(),
                'next_retry_at' => null,
                'last_error' => null,
            ])->save();
        } catch (Throwable $e) {
            $exhausted = $event->attempts >= $event->max_attempts;
            $backoffSeconds = min(3600, (int) pow(2, $event->attempts) * 15);

            $event->forceFill([
                'status' => $exhausted ? WebhookEvent::STATUS_DEAD_LETTER : WebhookEvent::STATUS_FAILED,
                'next_retry_at' => $exhausted ? null : now()->addSeconds($backoffSeconds),
                'last_error' => $e->getMessage(),
            ])->save();
        }

        return $event;
    }
}
