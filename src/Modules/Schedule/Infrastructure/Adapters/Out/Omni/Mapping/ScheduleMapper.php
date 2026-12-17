<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Mapping;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Shared\Infrastructure\Mapping\DateMapper;
use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;
use OmniTools\Shared\Infrastructure\Mapping\ValueMapper;

final class ScheduleMapper
{
    /** @return list<ScheduleItemDTO> */
    public function map(mixed $data): array
    {
        $data = ValueMapper::asArray($data);

        $body = ValueMapper::asArray($data['body'] ?? null);
        $dates = ValueMapper::asArray($data['dates'] ?? null);

        $items = [];

        foreach ($body as $lessons) {
            foreach (ValueMapper::asArray($lessons) as $lesson) {
                $items[] = $this->mapLesson(
                    ValueMapper::asArray($lesson),
                    $dates,
                );
            }
        }

        return $items;
    }

    /**
     * @param  array<array-key, mixed>  $lesson
     * @param  array<array-key, mixed>  $dates
     */
    private function mapLesson(array $lesson, array $dates): ScheduleItemDTO
    {
        $weekday = ValueMapper::asInt($lesson['weekday'] ?? null);
        $lessonNumber = ValueMapper::asNonNegativeInt($lesson['lenta'] ?? null);

        if ($weekday < 1 || $weekday > 7) {
            throw new MappingException('Invalid schedule weekday.');
        }

        $groups = ValueMapper::asString($lesson['groups'] ?? null);

        return new ScheduleItemDTO(
            lessonNumber: $lessonNumber,
            weekday: $weekday,
            date: DateMapper::asDate($dates[$weekday] ?? null),
            groups: ValueMapper::splitCommaSeparated($groups),
            classroom: ValueMapper::asString($lesson['num_rooms'] ?? null),
            subject: ValueMapper::asString($lesson['name_spec'] ?? null),
            startsAt: ValueMapper::asString($lesson['l_start'] ?? null),
            endsAt: ValueMapper::asString($lesson['l_end'] ?? null),
            type: ValueMapper::asString($lesson['scheduleType'] ?? null),
        );
    }
}
