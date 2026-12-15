<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Commands;

final readonly class ExportNewHomeworksCommand
{
    /**
     * @param  list<int>|null  $submissionIds
     */
    public function __construct(
        public string $sessionId,
        public ?array $submissionIds = null,
    ) {}
}
