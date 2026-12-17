<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;

final class ScheduleItemResource extends JsonResource
{
    /**
     * @return array{
     *     lessonNumber: int,
     *     weekday: int,
     *     date: string,
     *     groups: list<string>,
     *     classroom: string,
     *     subject: string,
     *     startsAt: string,
     *     endsAt: string,
     *     type: string,
     * }
     */
    public function toArray(Request $request): array
    {
        $item = $this->resource;

        if (! $item instanceof ScheduleItemDTO) {
            throw new LogicException('ScheduleItemResource expects ScheduleItemDTO.');
        }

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
