<?php

namespace Pterodactyl\Tests\Unit\PetroObsidra;

use InvalidArgumentException;
use PetroObsidra\Modules\Authentication\Services\IdentityMappingService;
use Pterodactyl\Models\User;
use Pterodactyl\Tests\TestCase;

class IdentityMappingServiceTest extends TestCase
{
    public function testItRejectsPlaintextOrHashedPasswordsInMetadata(): void
    {
        $service = new IdentityMappingService();
        $user = new User();
        $user->id = 1;

        $this->expectException(InvalidArgumentException::class);

        $service->linkUser(
            user: $user,
            obsidraUserId: 'obs_usr_123',
            tenantId: 'ten_1',
            metadata: ['password' => 'never-store-this']
        );
    }

    public function testItRejectsPasswordHashInMetadata(): void
    {
        $service = new IdentityMappingService();
        $user = new User();
        $user->id = 1;

        $this->expectException(InvalidArgumentException::class);

        $service->linkUser(
            user: $user,
            obsidraUserId: 'obs_usr_123',
            tenantId: 'ten_1',
            metadata: ['password_hash' => '$2y$10$abc']
        );
    }
}
