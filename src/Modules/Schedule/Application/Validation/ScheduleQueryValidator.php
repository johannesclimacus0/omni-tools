<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Validation;

use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

class ScheduleQueryValidator
{
    public function validate(ScheduleQuery $query): void
    {
        if ($query->from > $query->to) {
            throw new InvalidQueryException('Start date must be before end date');
        }

        if ($query->from->diff($query->to)->days + 1 > 31) {
            throw new InvalidQueryException('Interval must not exceed 31 days');
        }

    }
}
