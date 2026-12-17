<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;

final class NewHomeworkResource extends JsonResource
{
    /**
     * @return array{
     *     taskId: int,
     *     subjectId: int,
     *     subjectName: string,
     *     title: string,
     *     issuedAt: string,
     *     submissionId: int|null,
     *     studentId: int,
     *     studentName: string,
     *     groupName: string,
     *     submittedAt: string|null,
     *     mark: int|null,
     *     answerText: string|null,
     *     hasFile: bool,
     * }
     */
    public function toArray(Request $request): array
    {
        $homework = $this->resource;

        if (! $homework instanceof NewHomeworkDTO) {
            throw new LogicException('NewHomeworkResource expects NewHomeworkDTO.');
        }

        $submission = $homework->submission;

        return [
            'taskId' => $homework->taskId,
            'subjectId' => $homework->subjectId,
            'subjectName' => $homework->subjectName,
            'title' => $homework->title,
            'issuedAt' => $homework->issuedAt->format('Y-m-d'),
            'submissionId' => $submission->id,
            'studentId' => $submission->studentId,
            'studentName' => $submission->studentName,
            'groupName' => $submission->groupName,
            'submittedAt' => $submission->submittedAt?->format(DateTimeInterface::ATOM),
            'mark' => $submission->mark,
            'answerText' => $submission->answerText,
            'hasFile' => $submission->hasFile(),
        ];
    }
}
