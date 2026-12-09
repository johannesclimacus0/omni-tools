<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\In;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleItem;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleQuery;

interface GetSchedule
{
    /** @return list<ScheduleItem> */
    public function execute(ScheduleQuery $query): array;
}
