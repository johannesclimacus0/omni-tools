<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\DTO;

final readonly class OmniAccountDTO
{
    public function __construct(
        public int $id,
        public int $userId,
        public int $externalId,
        public string $fullName,
    ) {}
}
