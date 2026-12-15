<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;

final class ScheduleItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var ScheduleItemDTO $item */
        $item = $this->resource;

        return [
            'lessonNumber' => $item->lessonNumber,
            'weekday' => $item->weekday,
            'date' => $item->date->format('Y-m-d'),
            'groups' => $item->groups,
            'classroom' => $item->classroom,
            'subject' => $item->subject,
            'startsAt' => $item->startsAt,
            'endsAt' => $item->endsAt,
            'type' => $item->type,
        ];
    }
}
