<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\In;

use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;

interface ImportSchedule
{
    public function execute(ScheduleQuery $query): void;
}
