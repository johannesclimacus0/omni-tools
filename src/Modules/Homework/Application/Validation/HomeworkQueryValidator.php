<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Validation;

use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final class HomeworkQueryValidator
{
    public function validate(HomeworkQuery $query): void
    {
        if (trim($query->sessionId) === '') {
            throw new InvalidQueryException('SessionId must not be empty.');
        }

        if ($query->groupId <= 0) {
            throw new InvalidQueryException('GroupId must be positive.');
        }

        if ($query->subjectId <= 0) {
            throw new InvalidQueryException('SubjectId must be positive.');
        }

        if ($query->limit < HomeworkQuery::MIN_LIMIT || $query->limit > HomeworkQuery::MAX_LIMIT) {
            throw new InvalidQueryException(
                sprintf(
                    'Limit must be between %d and %d.',
                    HomeworkQuery::MIN_LIMIT,
                    HomeworkQuery::MAX_LIMIT,
                ),
            );
        }

        if ($query->offset < 0) {
            throw new InvalidQueryException('Offset cannot be negative.');
        }
    }

    public function validateSession(string $sessionId): void
    {
        if (trim($sessionId) === '') {
            throw new InvalidQueryException('Omni session is required.');
        }
    }
}
