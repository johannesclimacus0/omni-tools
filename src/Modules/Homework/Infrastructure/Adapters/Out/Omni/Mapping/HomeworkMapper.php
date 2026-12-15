<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\Mapping;

use OmniTools\Modules\Homework\Application\DTO\HomeworkSubmissionDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;
use OmniTools\Shared\Infrastructure\Mapping\DateMapper;
use OmniTools\Shared\Infrastructure\Mapping\ValueMapper;

final class HomeworkMapper
{
    /** @return list<HomeworkTaskDTO> */
    public function mapHomeworks(mixed $data): array
    {
        $data = ValueMapper::asArray($data);

        $header = ValueMapper::asArray($data['table_header'] ?? null);
        $body = ValueMapper::asArray($data['table_body'] ?? null);

        $submissionsByTask = [];

        foreach ($body as $student) {
            foreach (ValueMapper::asArray($student) as $taskId => $submission) {
                $submissionsByTask[$taskId][] = $this->mapSubmission(
                    ValueMapper::asArray($submission),
                );
            }
        }

        $tasks = [];

        foreach ($header as $task) {
            $task = ValueMapper::asArray($task);

            $taskId = ValueMapper::asInt($task['id_domzad'] ?? null);

            $tasks[] = $this->mapTask(
                $task,
                $submissionsByTask[$taskId] ?? [],
            );
        }

        return $tasks;
    }

    /** @return list<NewHomeworkDTO> */
    public function mapNewHomeworks(mixed $data): array
    {
        $data = ValueMapper::asArray($data);

        $homeworks = [];

        foreach (ValueMapper::asArray($data['homework'] ?? null) as $homework) {
            $homeworks[] = $this->mapNewHomework(
                ValueMapper::asArray($homework),
            );
        }

        return $homeworks;
    }

    /** @param array<array-key, mixed> $submission */
    private function mapSubmission(array $submission): HomeworkSubmissionDTO
    {
        return new HomeworkSubmissionDTO(
            id: ValueMapper::asNullableInt($submission['id_domzadstud'] ?? null),
            studentId: ValueMapper::asInt($submission['stud_stud'] ?? null),
            studentName: ValueMapper::asString($submission['fio_stud'] ?? null),
            groupName: ValueMapper::asString($submission['group'] ?? null),
            mark: ValueMapper::asNullableInt($submission['mark'] ?? null),
            answerText: ValueMapper::asNullableString($submission['answer_text'] ?? null),
            comment: ValueMapper::asNullableString($submission['coment'] ?? null),
            fileUrl: ValueMapper::asNullableString($submission['download_url_stud'] ?? null),
            submittedAt: DateMapper::asNullableDateTime($submission['time'] ?? null),
        );
    }

    /**
     * @param  array<array-key, mixed>  $task
     * @param  list<HomeworkSubmissionDTO>  $submissions
     */
    private function mapTask(array $task, array $submissions): HomeworkTaskDTO
    {
        return new HomeworkTaskDTO(
            id: ValueMapper::asInt($task['id_domzad'] ?? null),
            groupId: ValueMapper::asInt($task['id_tgroups'] ?? null),
            title: ValueMapper::asString($task['dz_theme'] ?? null),
            date: DateMapper::asDate($task['date'] ?? null),
            comment: ValueMapper::asNullableString($task['comment'] ?? null),
            fileUrl: ValueMapper::asNullableString($task['download_url'] ?? null),
            overdue: ValueMapper::asBool($task['overdue'] ?? null),
            submissions: $submissions,
        );
    }

    /** @param array<array-key, mixed> $homework */
    private function mapNewHomework(array $homework): NewHomeworkDTO
    {
        return new NewHomeworkDTO(
            taskId: ValueMapper::asInt($homework['id_domzad'] ?? null),
            subjectId: ValueMapper::asInt($homework['id_spec'] ?? null),
            subjectName: ValueMapper::asString($homework['name_spec'] ?? null),
            title: ValueMapper::asString($homework['theme'] ?? null),
            issuedAt: DateMapper::asDate($homework['teach_date'] ?? null),
            submission: new HomeworkSubmissionDTO(
                id: ValueMapper::asInt($homework['id'] ?? null),
                studentId: ValueMapper::asInt($homework['id_stud'] ?? null),
                studentName: ValueMapper::asString($homework['fio_stud'] ?? null),
                groupName: ValueMapper::asString($homework['group'] ?? null),
                mark: ValueMapper::asNullableInt($homework['mark'] ?? null),
                answerText: ValueMapper::asNullableString($homework['answer_text'] ?? null),
                comment: ValueMapper::asNullableString($homework['coment'] ?? null),
                fileUrl: ValueMapper::asNullableString($homework['download_url_stud'] ?? null),
                submittedAt: DateMapper::asNullableDateTime($homework['stud_date'] ?? null),
            ),
        );
    }
}
