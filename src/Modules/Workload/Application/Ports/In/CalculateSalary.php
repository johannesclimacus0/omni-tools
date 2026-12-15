<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\SalaryResultDTO;
use OmniTools\Modules\Workload\Application\Queries\CalculateSalaryQuery;

interface CalculateSalary
{
    public function execute(CalculateSalaryQuery $query): SalaryResultDTO;
}
