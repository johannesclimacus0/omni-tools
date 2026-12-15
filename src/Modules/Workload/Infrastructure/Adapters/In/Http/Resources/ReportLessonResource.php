<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;

final class ReportLessonResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var ReportLessonDTO $lesson */
        $lesson = $this->resource;

        return [
            'scheduleId' => $lesson->scheduleId,
            'lessonNumber' => $lesson->lessonNumber,
            'date' => $lesson->date->format('Y-m-d'),
            'groupId' => $lesson->groupId,
            'groupNames' => $lesson->groupNames,
            'disciplineId' => $lesson->disciplineId,
            'disciplineName' => $lesson->disciplineName,
            'topic' => $lesson->topic,
            'durationSeconds' => $lesson->durationSeconds,
        ];
    }
}
