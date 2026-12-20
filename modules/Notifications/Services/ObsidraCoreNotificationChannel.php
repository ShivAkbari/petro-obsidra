<?php

namespace PetroObsidra\Modules\Notifications\Services;

use PetroObsidra\Integrations\ObsidraCore\Contracts\ObsidraCoreInterface;
use PetroObsidra\Modules\Notifications\Contracts\NotificationDispatcherInterface;

class ObsidraCoreNotificationChannel implements NotificationDispatcherInterface
{
    public function __construct(private ObsidraCoreInterface $obsidraCore)
    {
    }

    public function dispatch(string $obsidraUserId, string $eventType, array $payload): bool
    {
        if (!$this->obsidraCore->isConfigured()) {
            return false;
        }

        return $this->obsidraCore->sendNotification($obsidraUserId, $eventType, $payload);
    }
}
