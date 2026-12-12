<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Validation;

use InvalidArgumentException;
use OmniTools\Modules\Homework\Application\DTO\HomeworkQuery;

class HomeworkQueryValidator
{
    public function validate(HomeworkQuery $query): void
    {
        if ($query->groupId <= 0) {
            throw new InvalidArgumentException('GroupId must be positive');
        }

        if ($query->subjectId <= 0) {
            throw new InvalidArgumentException('Subjectid must be positive');
        }

        if ($query->limit > 50 || $query->limit < 1) {
            throw new InvalidArgumentException('Limit must be between 1 and 50');
        }

        if ($query->offset < 0) {
            throw new InvalidArgumentException('Offset cannot be negative');
        }

        if (! is_string($query->sessionId) || $query->sessionId === '') {
            throw new InvalidArgumentException('SessionId must not be empty');
        }
    }
}
