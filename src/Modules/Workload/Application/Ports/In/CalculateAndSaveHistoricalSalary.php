<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\CalculateAndSaveHistoricalSalaryCommand;

interface CalculateAndSaveHistoricalSalary
{
    public function execute(CalculateAndSaveHistoricalSalaryCommand $command): int;
}
