<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class HomeworkExportItem
{
    public function __construct(
        public string $issuedAt,
        public HomeworkSubmission $submission,
        public int $taskId,
        public string $title,
    ) {}
}
