<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\Out;

use DateTimeImmutable;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

interface ScheduleRepository
{
    /** @param list<ScheduleItemDTO> $items */
    public function recordObservations(OmniAccountIdentityDTO $account, array $items, DateTimeImmutable $retrievedAt): void;
}
