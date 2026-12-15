<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;

final class NewHomeworkResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var NewHomeworkDTO $homework */
        $homework = $this->resource;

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
