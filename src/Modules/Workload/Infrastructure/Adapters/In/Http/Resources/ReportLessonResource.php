<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;

final class ReportLessonResource extends JsonResource
{
    /**
     * @return array{
     *     scheduleId: int,
     *     lessonNumber: int,
     *     date: string,
     *     groupId: int,
     *     groupNames: list<string>,
     *     disciplineId: int,
     *     disciplineName: string,
     *     topic: string|null,
     *     durationSeconds: int,
     * }
     */
    public function toArray(Request $request): array
    {
        $lesson = $this->resource;

        if (! $lesson instanceof ReportLessonDTO) {
            throw new LogicException('ReportLessonResource expects ReportLessonDTO.');
        }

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
