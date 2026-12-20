<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\UpdateWorkloadPreferencesCommand;
use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;

interface UpdateWorkloadPreferences
{
    public function execute(UpdateWorkloadPreferencesCommand $command): WorkloadPreferencesDTO;
}
