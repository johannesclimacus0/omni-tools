<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\DTO;

use DateTimeImmutable;

final readonly class ScheduleItemDTO
{
    /** @param list<string> $groups */
    public function __construct(
        public int $lessonNumber,
        public int $weekday,
        public DateTimeImmutable $date,
        public array $groups,
        public string $classroom,
        public string $subject,
        public string $startsAt,
        public string $endsAt,
        public string $type,
    ) {}
}
