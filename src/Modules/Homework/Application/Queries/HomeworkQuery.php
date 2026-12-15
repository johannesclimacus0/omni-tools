<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Queries;

final readonly class HomeworkQuery
{
    public function __construct(
        public string $sessionId,
        public int $groupId,
        public int $subjectId,
        public int $limit = 10,
        public int $offset = 0,
    ) {}
}
