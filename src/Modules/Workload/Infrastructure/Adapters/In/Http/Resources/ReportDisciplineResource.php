<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Workload\Application\DTO\ReportDisciplineDTO;

final class ReportDisciplineResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var ReportDisciplineDTO $discipline */
        $discipline = $this->resource;

        return [
            'name' => $discipline->name,
            'lessonCount' => $discipline->lessonCount,
            'durationSeconds' => $discipline->durationSeconds,
        ];
    }
}
