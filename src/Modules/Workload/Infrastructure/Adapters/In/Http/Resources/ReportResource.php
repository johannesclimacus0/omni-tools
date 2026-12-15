<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Workload\Application\DTO\ReportDTO;

final class ReportResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var ReportDTO $report */
        $report = $this->resource;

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
