<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Queries;

final readonly class HomeworkQuery
{
    public const int MIN_LIMIT = 1;

    public const int MAX_LIMIT = 50;

    public const int DEFAULT_LIMIT = 10;

    public const int DEFAULT_OFFSET = 0;

    public function __construct(
        public string $sessionId,
        public int $groupId,
        public int $subjectId,
        public int $limit = self::DEFAULT_LIMIT,
        public int $offset = self::DEFAULT_OFFSET,
    ) {}
}
