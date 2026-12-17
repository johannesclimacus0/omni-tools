<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\In;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;

interface GetSchedule
{
    /** @return list<ScheduleItemDTO> */
    public function execute(ScheduleQuery $query): array;
}
