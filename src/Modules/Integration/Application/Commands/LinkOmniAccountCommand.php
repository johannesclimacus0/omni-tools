<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Commands;

use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class LinkOmniAccountCommand
{
    public function __construct(
        public int $userId,
        public int $id,
        public string $sessionId,
    ) {
        if ($userId <= 0 || $id <= 0 || trim($sessionId) === '') {
            throw new InvalidQueryException('Invalid account linking context.');
        }
    }
}
