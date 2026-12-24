<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Commands;

use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class ReconnectOmniAccountCommand
{
    public function __construct(
        public int $userId,
        public int $id,
        public CredentialsDTO $credentials,
    ) {
        if ($userId <= 0 || $id <= 0) {
            throw new InvalidQueryException('Invalid identifier.');
        }
    }
}
