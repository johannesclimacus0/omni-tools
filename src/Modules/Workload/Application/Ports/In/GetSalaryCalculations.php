<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationPageDTO;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationsQuery;

interface GetSalaryCalculations
{
    public function execute(GetSalaryCalculationsQuery $query): SalaryCalculationPageDTO;
}
