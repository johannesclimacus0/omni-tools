<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\Mapping;

use OmniTools\Modules\Homework\Application\DTO\HomeworkSubmission;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTask;
use RuntimeException;

class HomeworkMapper
{
    /** @return list<HomeworkTask> */
    public function map(mixed $data): array
    {
        if (
            ! is_array($data)
            || ! is_array($data['table_header'] ?? null)
            || ! is_array($data['table_body'] ?? null)
        ) {
            throw new RuntimeException('Invalid homework response.');
        }

        $submissionsByTask = [];

        foreach ($data['table_body'] as $student) {
            foreach ($student as $taskId => $submission) {
                $submissionsByTask[$taskId][] = $this->mapSubmission($submission);
            }
        }

        $tasks = [];

        foreach ($data['table_header'] as $task) {
            if (! is_array($task)) {
                throw new RuntimeException('Invalid homework task.');
            }

            $taskId = $this->integer($task['id_domzad'] ?? null);

            $tasks[] = $this->mapTask($task, $submissionsByTask[$taskId] ?? []);
        }

        return $tasks;
    }

    /**
     * @param  array<array-key, mixed>  $submission
     */
    private function mapSubmission(array $submission): HomeworkSubmission
    {
        return new HomeworkSubmission(
            id: $this->nullableInteger($submission['id_domzadstud'] ?? null),
            studentId: $this->integer($submission['stud_stud'] ?? null),
            studentName: $this->string($submission['fio_stud'] ?? null),
            groupName: $this->string($submission['group'] ?? null),
            mark: $this->nullableInteger($submission['mark'] ?? null),
            answerText: $this->nullableString($submission['answer_text'] ?? null),
            comment: $this->nullableString($submission['coment'] ?? null),
            fileUrl: $this->nullableString($submission['download_url_stud'] ?? null),
            submittedAt: $this->nullableString($submission['time'] ?? null),
        );
    }

    /**
     * @param  array<array-key, mixed>  $task
     * @param  list<HomeworkSubmission>  $submissions
     */
    private function mapTask(array $task, array $submissions): HomeworkTask
    {
        return new HomeworkTask(
            id: $this->integer($task['id_domzad'] ?? null),
            groupId: $this->integer($task['id_tgroups'] ?? null),
            title: $this->string($task['dz_theme'] ?? null),
            date: $this->string($task['date'] ?? null),
            comment: $this->nullableString($task['comment'] ?? null),
            fileUrl: $this->nullableString($task['download_url'] ?? null),
            overdue: $this->boolean($task['overdue'] ?? null),
            submissions: $submissions,
        );
    }

    private function integer(mixed $value): int
    {
        if (! is_string($value) && ! is_int($value)) {
            throw new RuntimeException('Invalid integer value.');
        }

        $integer = filter_var($value, FILTER_VALIDATE_INT);

        if ($integer === false) {
            throw new RuntimeException('Invalid integer value.');
        }

        return $integer;
    }

    private function nullableInteger(mixed $value): ?int
    {
        return $value === null ? null : $this->integer($value);
    }

    private function string(mixed $value): string
    {
        if (! is_string($value)) {
            throw new RuntimeException('Invalid string value.');
        }

        return $value;
    }

    private function nullableString(mixed $value): ?string
    {
        return $value === null ? null : $this->string($value);
    }

    private function boolean(mixed $value): bool
    {
        return match ($value) {
            true, '1', 1 => true,
            false, '0', 0 => false,
            default => throw new RuntimeException('Invalid boolean value.'),
        };
    }
}
