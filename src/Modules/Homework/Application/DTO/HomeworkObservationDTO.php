<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

use DateTimeImmutable;

final readonly class HomeworkObservationDTO
{
    /** @param list<HomeworkSubmissionDTO> $submissions */
    public function __construct(
        public int $taskId,
        public ?int $groupId,
        public int $subjectId,
        public string $title,
        public DateTimeImmutable $issuedOn,
        public array $submissions,
    ) {}

    public static function fromTask(HomeworkTaskDTO $task, int $subjectId): self
    {
        return new self($task->id, $task->groupId, $subjectId, $task->title, $task->date, $task->submissions);
    }

    public static function fromNewHomework(NewHomeworkDTO $homework): self
    {
        return new self($homework->taskId, null, $homework->subjectId, $homework->title, $homework->issuedAt, [$homework->submission]);
    }
}
