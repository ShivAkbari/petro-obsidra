<?php

namespace PetroObsidra\Modules\Notifications\Contracts;

interface NotificationDispatcherInterface
{
    public function dispatch(string $obsidraUserId, string $eventType, array $payload): bool;
}
