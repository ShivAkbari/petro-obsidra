<?php

namespace Pterodactyl\Console\Commands\PetroObsidra;

use Illuminate\Console\Command;
use PetroObsidra\Modules\Api\Services\AuditLogger;
use PetroObsidra\Modules\Api\Services\WebhookProcessor;
use Pterodactyl\Models\PetroObsidra\WebhookEvent;

class ProcessWebhooksCommand extends Command
{
    protected $signature = 'petro:webhooks:process {--limit=50 : Maximum events to process}';

    protected $description = 'Process pending and due retry webhook events in Petro-OBSIDRA.';

    public function handle(WebhookProcessor $processor, AuditLogger $audit): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $events = WebhookEvent::query()
            ->whereIn('status', [WebhookEvent::STATUS_PENDING, WebhookEvent::STATUS_FAILED])
            ->where(function ($q) {
                $q->whereNull('next_retry_at')->orWhere('next_retry_at', '<=', now());
            })
            ->orderBy('id')
            ->limit($limit)
            ->get();

        foreach ($events as $event) {
            $processor->process($event, function (WebhookEvent $e) use ($audit) {
                $audit->record(
                    integrationKey: $e->source,
                    action: 'webhook.processed',
                    status: 'completed',
                    actorType: 'scheduler',
                    targetType: 'webhook_event',
                    targetId: $e->event_uuid,
                    context: ['event_type' => $e->event_type]
                );
            });
        }

        $this->info("Processed {$events->count()} webhook event(s).");

        return self::SUCCESS;
    }
}
