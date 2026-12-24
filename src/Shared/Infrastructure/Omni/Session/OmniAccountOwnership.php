<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

interface OmniAccountOwnership
{
    public function findIdentity(int $userId, int $accountId): ?OmniAccountIdentityDTO;

    public function owns(int $userId, int $accountId): bool;
}
