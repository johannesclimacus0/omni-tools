<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Modules\Workload\Application\Queries\GetWorkloadPreferencesQuery;

interface GetWorkloadPreferences
{
    public function execute(GetWorkloadPreferencesQuery $query): WorkloadPreferencesDTO;
}
