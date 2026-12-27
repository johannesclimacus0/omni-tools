<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Domain\ValueObjects;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class ScheduleParametersVO
{
    public function __construct(
        public DateTimeImmutable $from,
        public DateTimeImmutable $to,
    ) {
        if ($from->diff($to)->days >= 31) {
            throw new InvalidArgumentException('Schedule interval must not exceed 31 days.');
        }

        if ($from > $to) {
            throw new InvalidArgumentException('Start date cannot be after end date.');
        }
    }
}
