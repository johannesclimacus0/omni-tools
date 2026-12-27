<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class TaskTypeVO
{
    public function __construct(
        public string $value,
    ) {
        if (
            strlen($value) > 100
            || preg_match('/\A[a-z](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z](?:[a-z0-9-]*[a-z0-9])?)*\z/', $value) !== 1
        ) {
            throw new InvalidArgumentException('Invalid identifier format.');
        }
    }
}
