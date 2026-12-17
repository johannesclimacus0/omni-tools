<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\ReportDisciplineDTO;

final class ReportDisciplineResource extends JsonResource
{
    /**
     * @return array{
     *     name: string,
     *     lessonCount: int,
     *     durationSeconds: int,
     * }
     */
    public function toArray(Request $request): array
    {
        $discipline = $this->resource;

        if (! $discipline instanceof ReportDisciplineDTO) {
            throw new LogicException('ReportDisciplineResource expects ReportDisciplineDTO.');
        }

        return [
            'name' => $discipline->name,
            'lessonCount' => $discipline->lessonCount,
            'durationSeconds' => $discipline->durationSeconds,
        ];
    }
}
