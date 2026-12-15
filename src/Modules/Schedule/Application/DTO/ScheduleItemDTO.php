<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\DTO;

final readonly class ScheduleItemDTO
{
    /** @param list<string> $groups */
    public function __construct(
        public int $lessonNumber,
        public int $weekday,
        public string $date,
        public array $groups,
        public string $classroom,
        public string $subject,
        public string $startsAt,
        public string $endsAt,
        public string $type,
    ) {}
}
