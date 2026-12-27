<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class HomeworkParametersVO
{
    public function __construct(
        public int $groupId,
        public int $subjectId,
        public int $limit = 10,
        public int $offset = 0,
    ) {
        if ($groupId <= 0 || $subjectId <= 0) {
            throw new InvalidArgumentException('Invalid identifier.');
        }

        if ($limit < 1 || $limit > 50) {
            throw new InvalidArgumentException('Invalid limit.');
        }

        if ($offset < 0) {
            throw new InvalidArgumentException('Invalid offset.');
        }
    }
}
