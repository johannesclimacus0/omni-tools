<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Validation;

use InvalidArgumentException;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;

class ScheduleQueryValidator
{
    public function validate(ScheduleQuery $query): void
    {
        if ($query->from > $query->to) {
            throw new InvalidArgumentException('Start date must be before end date');
        }

        if ($query->from->diff($query->to)->days + 1 > 31) {
            throw new InvalidArgumentException('Interval must not exceed 31 days');
        }

    }
}
