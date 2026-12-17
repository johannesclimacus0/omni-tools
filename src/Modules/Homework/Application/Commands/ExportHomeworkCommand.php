<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Commands;

use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;

final readonly class ExportHomeworkCommand
{
    public const int MAX_TASK_IDS = 50;

    /** @param list<int> $taskIds */
    public function __construct(
        public HomeworkQuery $query,
        public array $taskIds,
    ) {}
}
