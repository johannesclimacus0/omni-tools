<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Validation;

use InvalidArgumentException;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;

class ReportQueryValidator
{
    public function validate(ReportQuery $query): void
    {
        if (trim($query->sessionId) === '') {
            throw new InvalidArgumentException('SessionId is required');
        }

        if ($query->month < 1 || $query->month > 12) {
            throw new InvalidArgumentException('Month must be between 1 and 12');
        }

        if ($query->year < 1 || $query->year > 9999) {
            throw new InvalidArgumentException('Year must be between 1 and 9999');
        }
    }
}
