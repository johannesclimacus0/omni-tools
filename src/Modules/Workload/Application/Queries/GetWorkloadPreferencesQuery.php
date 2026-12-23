<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Queries;

use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class GetWorkloadPreferencesQuery
{
    public function __construct(
        public int $userId,
    ) {
        if ($userId <= 0) {
            throw new InvalidQueryException('User ID must be positive.');
        }
    }
}
