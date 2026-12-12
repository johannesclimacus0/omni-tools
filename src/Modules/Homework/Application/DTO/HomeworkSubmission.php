<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class HomeworkSubmission
{
    public function __construct(
        public ?int $id,
        public int $studentId,
        public string $studentName,
        public string $groupName,
        public ?int $mark,
        public ?string $answerText,
        public ?string $comment,
        public ?string $fileUrl,
        public ?string $submittedAt,
    ) {}

    public function hasFile(): bool
    {
        return $this->fileUrl !== null;
    }
}
