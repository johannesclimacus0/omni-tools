<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\ValueObjects;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class ScheduleParametersVO
{
    public function __construct(
        public DateTimeImmutable $from,
        public DateTimeImmutable $to,
    ) {
        if ($from > $to) {
            throw new InvalidArgumentException('Start date cannot be after end date.');
        }
    }
}
