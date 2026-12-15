<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Homework\Application\DTO\HomeworkSubmissionDTO;

final class HomeworkSubmissionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var HomeworkSubmissionDTO $submission */
        $submission = $this->resource;

        return [
            'id' => $submission->id,
            'studentId' => $submission->studentId,
            'studentName' => $submission->studentName,
            'groupName' => $submission->groupName,
            'mark' => $submission->mark,
            'answerText' => $submission->answerText,
            'comment' => $submission->comment,
            'fileUrl' => $submission->fileUrl,
            'submittedAt' => $submission->submittedAt?->format(DateTimeInterface::ATOM),
        ];
    }
}
