<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

interface OmniAccountOwnership
{
    public function owns(int $userId, int $accountId): bool;
}
