<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class WorkloadParametersVO
{
    public function __construct(
        public int $month,
        public int $year,
    ) {
        if ($month < 1 || $month > 12) {
            throw new InvalidArgumentException('Invalid month.');
        }

        if ($year < 1 || $year > 9999) {
            throw new InvalidArgumentException('Invalid year.');
        }
    }
}
