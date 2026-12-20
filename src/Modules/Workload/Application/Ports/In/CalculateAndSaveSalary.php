<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\CalculateAndSaveSalaryCommand;

interface CalculateAndSaveSalary
{
    public function execute(CalculateAndSaveSalaryCommand $command): int;
}
