<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class HomeworkExportItemDTO
{
    public function __construct(
        public int $taskId,
        public int $subjectId,
        public string $subjectName,
        public string $title,
        public string $issuedAt,
        public HomeworkSubmissionDTO $submission,
    ) {}
}
