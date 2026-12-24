<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Commands;

use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class DisconnectOmniAccountCommand
{
    public function __construct(
        public int $userId,
        public int $id,
    ) {
        if ($userId <= 0 || $id <= 0) {
            throw new InvalidQueryException('Invalid identifier.');
        }
    }
}
