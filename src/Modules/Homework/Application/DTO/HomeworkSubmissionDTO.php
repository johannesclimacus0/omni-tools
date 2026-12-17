<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

use DateTimeImmutable;

final readonly class HomeworkSubmissionDTO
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
        public ?DateTimeImmutable $submittedAt,
    ) {}

    public function hasFile(): bool
    {
        return $this->fileUrl !== null;
    }

    public function hasText(): bool
    {
        return $this->answerText !== null && trim($this->answerText) !== '';
    }

    public function isSubmitted(): bool
    {
        return $this->id !== null;
    }

    public function hasContent(): bool
    {
        return $this->hasFile() || $this->hasText();
    }
}
