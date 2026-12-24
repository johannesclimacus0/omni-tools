<?php

declare(strict_types=1);

namespace OmniTools\Shared\Application\DTO;

final readonly class OmniAccountIdentityDTO
{
    public function __construct(
        public int $userId,
        public int $accountId,
        public int $externalId,
    ) {}
}
