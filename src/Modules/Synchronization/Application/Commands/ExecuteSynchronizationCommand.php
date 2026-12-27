<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\Commands;

use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class ExecuteSynchronizationCommand
{
    public function __construct(
        public int $runId,
    ) {
        if ($runId <=0) {
            throw new InvalidQueryException('Run id must be a positive integer.');
        }
    }
}
