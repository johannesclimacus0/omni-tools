<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Calendar;

use DateTimeImmutable;

final class WeekOffsetCalculator
{
    /** @return list<int> */
    public function calculate(
        DateTimeImmutable $from,
        DateTimeImmutable $to,
        DateTimeImmutable $now,
    ): array {
        $currentMonday = $this->monday($now);
        $fromMonday = $this->monday($from);
        $toMonday = $this->monday($to);

        $fromOffset = $this->offset($currentMonday, $fromMonday);
        $toOffset = $this->offset($currentMonday, $toMonday);

        return range($fromOffset, $toOffset);
    }

    private function monday(DateTimeImmutable $date): DateTimeImmutable
    {
        return $date->modify('monday this week')->setTime(0, 0);
    }

    private function offset(
        DateTimeImmutable $current,
        DateTimeImmutable $target,
    ): int {
        $days = (int) $current->diff($target)->format('%r%a');

        return intdiv($days, 7);
    }
}
