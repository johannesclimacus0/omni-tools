<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

use DateTimeImmutable;

final readonly class HomeworkTaskDTO
{
    /** @param list<HomeworkSubmissionDTO> $submissions */
    public function __construct(
        public int $id,
        public int $groupId,
        public string $title,
        public DateTimeImmutable $date,
        public ?string $comment,
        public ?string $fileUrl,
        public bool $overdue,
        public array $submissions,
    ) {}
}
