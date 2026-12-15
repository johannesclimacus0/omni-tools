<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\Mapping;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Config;
use OmniTools\Modules\Homework\Application\DTO\HomeworkSubmissionDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;
use RuntimeException;

class HomeworkMapper
{
    /** @return list<HomeworkTaskDTO> */
    public function mapHomeworks(mixed $data): array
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

    /** @return list<NewHomeworkDTO> */
    public function mapNewHomeworks(mixed $data): array
    {
        if (! is_array($data) || ! is_array($data['homework'] ?? null)) {
            throw new RuntimeException('Invalid new homework response.');
        }

        $homeworks = [];

        foreach ($data['homework'] as $homework) {
            if (! is_array($homework)) {
                throw new RuntimeException('Invalid new homework item.');
            }

            $homeworks[] = $this->mapNewHomework($homework);
        }

        return $homeworks;
    }

    /**
     * @param  array<array-key, mixed>  $submission
     */
    private function mapSubmission(array $submission): HomeworkSubmissionDTO
    {
        return new HomeworkSubmissionDTO(
            id: $this->nullableInteger($submission['id_domzadstud'] ?? null),
            studentId: $this->integer($submission['stud_stud'] ?? null),
            studentName: $this->string($submission['fio_stud'] ?? null),
            groupName: $this->string($submission['group'] ?? null),
            mark: $this->nullableInteger($submission['mark'] ?? null),
            answerText: $this->nullableString($submission['answer_text'] ?? null),
            comment: $this->nullableString($submission['coment'] ?? null),
            fileUrl: $this->nullableString($submission['download_url_stud'] ?? null),
            submittedAt: $this->nullableDateTime($submission['time'] ?? null),
        );
    }

    /**
     * @param  array<array-key, mixed>  $task
     * @param  list<HomeworkSubmissionDTO>  $submissions
     */
    private function mapTask(array $task, array $submissions): HomeworkTaskDTO
    {
        return new HomeworkTaskDTO(
            id: $this->integer($task['id_domzad'] ?? null),
            groupId: $this->integer($task['id_tgroups'] ?? null),
            title: $this->string($task['dz_theme'] ?? null),
            date: $this->date($task['date'] ?? null),
            comment: $this->nullableString($task['comment'] ?? null),
            fileUrl: $this->nullableString($task['download_url'] ?? null),
            overdue: $this->boolean($task['overdue'] ?? null),
            submissions: $submissions,
        );
    }

    /** @param array<array-key, mixed> $homework */
    private function mapNewHomework(array $homework): NewHomeworkDTO
    {
        return new NewHomeworkDTO(
            taskId: $this->integer($homework['id_domzad'] ?? null),
            subjectId: $this->integer($homework['id_spec'] ?? null),
            subjectName: $this->string($homework['name_spec'] ?? null),
            title: $this->string($homework['theme'] ?? null),
            issuedAt: $this->date($homework['teach_date'] ?? null),
            submission: new HomeworkSubmissionDTO(
                id: $this->integer($homework['id'] ?? null),
                studentId: $this->integer($homework['id_stud'] ?? null),
                studentName: $this->string($homework['fio_stud'] ?? null),
                groupName: $this->string($homework['group'] ?? null),
                mark: $this->nullableInteger($homework['mark'] ?? null),
                answerText: $this->nullableString($homework['answer_text'] ?? null),
                comment: $this->nullableString($homework['coment'] ?? null),
                fileUrl: $this->nullableString($homework['download_url_stud'] ?? null),
                submittedAt: $this->nullableDateTime($homework['stud_date'] ?? null),
            ),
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

    private function date(
        mixed $value,
        string $format = 'Y-m-d',
    ): DateTimeImmutable {
        $value = $this->string($value);

        if (str_contains($value, "\0")) {
            throw new RuntimeException('Invalid homework date.');
        }

        $date = DateTimeImmutable::createFromFormat(
            '!'.$format,
            $value,
            new DateTimeZone(Config::string('omni.timezone')),
        );

        if ($date === false || $date->format($format) !== $value) {
            throw new RuntimeException('Invalid homework date.');
        }

        return $date;
    }

    private function nullableDateTime(mixed $value): ?DateTimeImmutable
    {
        return $value === null
            ? null
            : $this->date($value, 'Y-m-d H:i:s');
    }
}
