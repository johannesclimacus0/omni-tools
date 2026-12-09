<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\DTO;

use DateTimeImmutable;

final readonly class ScheduleQuery
{
    public function __construct(
        public string $sessionId,
        public DateTimeImmutable $from,
        public DateTimeImmutable $to,
    ) {}
}
