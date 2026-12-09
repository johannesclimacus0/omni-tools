<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\Out;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleItem;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleQuery;

interface ScheduleGateway
{
    /** @return list<ScheduleItem> */
    public function getSchedule(ScheduleQuery $query): array;
}
