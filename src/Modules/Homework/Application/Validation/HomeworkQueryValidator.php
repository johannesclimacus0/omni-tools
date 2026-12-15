<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Validation;

use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

class HomeworkQueryValidator
{
    public function validate(HomeworkQuery $query): void
    {
        if ($query->groupId <= 0) {
            throw new InvalidQueryException('GroupId must be positive');
        }

        if ($query->subjectId <= 0) {
            throw new InvalidQueryException('Subjectid must be positive');
        }

        if ($query->limit > 50 || $query->limit < 1) {
            throw new InvalidQueryException('Limit must be between 1 and 50');
        }

        if ($query->offset < 0) {
            throw new InvalidQueryException('Offset cannot be negative');
        }

        if ($query->sessionId === '') {
            throw new InvalidQueryException('SessionId must not be empty');
        }
    }
}
