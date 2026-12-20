<?php

namespace PetroObsidra\Modules\GameHosting\Contracts;

use Pterodactyl\Models\Server;

interface GameHostingEngineInterface
{
    public function getEngineName(): string;

    public function sendPowerSignal(Server $server, string $signal): void;
}
