<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\Out;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleQuery;

interface ScheduleGateway
{
    /** @return list<ScheduleItemDTO> */
    public function getSchedule(ScheduleQuery $query): array;
}
