<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Validation;

use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final class ScheduleQueryValidator
{
    private const int MAX_INTERVAL_DAYS = 31;

    public function validate(ScheduleQuery $query): void
    {
        if (trim($query->sessionId) === '') {
            throw new InvalidQueryException('SessionId must not be empty.');
        }

        if ($query->from > $query->to) {
            throw new InvalidQueryException('Start date must be before end date.');
        }

        if ($query->from->diff($query->to)->days + 1 > self::MAX_INTERVAL_DAYS) {
            throw new InvalidQueryException(
                sprintf(
                    'Interval must not exceed %d days.',
                    self::MAX_INTERVAL_DAYS,
                ),
            );
        }
    }
}
