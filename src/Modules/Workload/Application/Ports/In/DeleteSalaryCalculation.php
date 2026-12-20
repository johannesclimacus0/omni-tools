<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\DeleteSalaryCalculationCommand;

interface DeleteSalaryCalculation
{
    public function execute(DeleteSalaryCalculationCommand $command): void;
}
