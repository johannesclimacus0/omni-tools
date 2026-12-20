<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Commands;

use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class UpdateWorkloadPreferencesCommand
{
    public function __construct(
        public int $userId,
        public WorkloadPreferencesDTO $preferences,
    ) {
        if ($userId <= 0) {
            throw new InvalidQueryException('User ID must be positive.');
        }
    }
}
