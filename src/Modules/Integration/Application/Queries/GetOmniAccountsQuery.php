<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Queries;

use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class GetOmniAccountsQuery
{
    public function __construct(
        public int $userId,
    ) {
        if ($userId <= 0) {
            throw new InvalidQueryException('Invalid user identifier.');
        }
    }
}
