<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\ReportDTO;

final class ReportResource extends JsonResource
{
    /**
     * @return array{
     *     teacherId: int,
     *     startsAt: string,
     *     endsAt: string,
     *     dayCount: int,
     *     totalPairs: int,
     *     totalHours: string,
     *     totalEventPairs: int,
     *     totalEventHours: string,
     *     lessons: AnonymousResourceCollection,
     *     disciplines: AnonymousResourceCollection,
     * }
     */
    public function toArray(Request $request): array
    {
        $report = $this->resource;

        if (! $report instanceof ReportDTO) {
            throw new LogicException('ReportResource expects ReportDTO.');
        }

        return [
            'teacherId' => $report->teacherId,
            'startsAt' => $report->startsAt->format('Y-m-d'),
            'endsAt' => $report->endsAt->format('Y-m-d'),
            'dayCount' => $report->dayCount,
            'totalPairs' => $report->totalPairs,
            'totalHours' => $report->totalHours,
            'totalEventPairs' => $report->totalEventPairs,
            'totalEventHours' => $report->totalEventHours,
            'lessons' => ReportLessonResource::collection(
                $report->lessons,
            ),
            'disciplines' => ReportDisciplineResource::collection(
                $report->disciplines,
            ),
        ];
    }
}
