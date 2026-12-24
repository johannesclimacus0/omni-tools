<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\Out;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleResultDTO;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;

interface ScheduleGateway
{
    public function getSchedule(ScheduleQuery $query): ScheduleResultDTO;
}
