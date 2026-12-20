<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationQuery;

interface GetSalaryCalculation
{
    public function execute(GetSalaryCalculationQuery $query): SavedSalaryCalculationDTO;
}
