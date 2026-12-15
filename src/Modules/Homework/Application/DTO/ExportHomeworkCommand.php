<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class ExportHomeworkCommand
{
    /**
     * @param  list<int>  $taskIds
     */
    public function __construct(
        public HomeworkQuery $query,
        public array $taskIds,
    ) {}
}
