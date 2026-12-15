<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Mapping;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Config;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use RuntimeException;

final class ScheduleMapper
{
    /** @return list<ScheduleItemDTO> */
    public function map(mixed $data): array
    {
        if (
            ! is_array($data)
            || ! is_array($data['body'] ?? null)
            || ! is_array($data['dates'] ?? null)
        ) {
            throw new RuntimeException('Invalid schedule response.');
        }

        $items = [];

        foreach ($data['body'] as $lessons) {
            if (! is_array($lessons)) {
                throw new RuntimeException('Invalid schedule row.');
            }

            foreach ($lessons as $lesson) {
                if (! is_array($lesson)) {
                    throw new RuntimeException('Invalid schedule item.');
                }

                $items[] = $this->mapLesson($lesson, $data['dates']);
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
        $weekday = $this->integer($lesson['weekday'] ?? null);
        $lessonNumber = $this->integer($lesson['lenta'] ?? null);

        if ($weekday < 1 || $weekday > 7 || $lessonNumber < 0) {
            throw new RuntimeException('Invalid schedule position.');
        }

        $groups = $this->string($lesson['groups'] ?? null);

        return new ScheduleItemDTO(
            lessonNumber: $lessonNumber,
            weekday: $weekday,
            date: $this->date($dates[$weekday] ?? null),
            groups: $this->mapGroups($groups),
            classroom: $this->string($lesson['num_rooms'] ?? null),
            subject: $this->string($lesson['name_spec'] ?? null),
            startsAt: $this->string($lesson['l_start'] ?? null),
            endsAt: $this->string($lesson['l_end'] ?? null),
            type: $this->string($lesson['scheduleType'] ?? null),
        );
    }

    /** @return list<string> */
    private function mapGroups(string $groups): array
    {
        return explode(',', $groups)
                |> (fn ($x) => array_map('trim', $x))
                |> (fn ($x) => array_filter($x, static fn (string $group): bool => $group !== ''))
                |> array_values(...);
    }

    private function integer(mixed $value): int
    {
        if (! is_string($value) && ! is_int($value)) {
            throw new RuntimeException('Invalid integer value.');
        }

        $integer = filter_var($value, FILTER_VALIDATE_INT);

        if (! is_int($integer)) {
            throw new RuntimeException('Invalid integer value.');
        }

        return $integer;
    }

    private function string(mixed $value): string
    {
        if (! is_string($value)) {
            throw new RuntimeException('Invalid string value.');
        }

        return $value;
    }

    private function date(mixed $value): DateTimeImmutable
    {
        $value = $this->string($value);

        if (preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $value) !== 1) {
            throw new RuntimeException('Invalid schedule date.');
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value,
            new DateTimeZone(Config::string('omni.timezone')),
        );

        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new RuntimeException('Invalid schedule date.');
        }

        return $date;
    }
}
