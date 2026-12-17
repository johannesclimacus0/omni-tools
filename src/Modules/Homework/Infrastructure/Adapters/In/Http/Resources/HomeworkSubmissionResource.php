<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Homework\Application\DTO\HomeworkSubmissionDTO;

final class HomeworkSubmissionResource extends JsonResource
{
    /**
     * @return array{
     *     id: int|null,
     *     studentId: int,
     *     studentName: string,
     *     groupName: string,
     *     mark: int|null,
     *     answerText: string|null,
     *     comment: string|null,
     *     fileUrl: string|null,
     *     submittedAt: string|null,
     * }
     */
    public function toArray(Request $request): array
    {
        $submission = $this->resource;

        if (! $submission instanceof HomeworkSubmissionDTO) {
            throw new LogicException('HomeworkSubmissionResource expects HomeworkSubmissionDTO.');
        }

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
