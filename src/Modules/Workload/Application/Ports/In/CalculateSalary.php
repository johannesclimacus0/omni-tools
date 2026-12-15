<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\CalculateSalaryQuery;
use OmniTools\Modules\Workload\Application\DTO\SalaryResultDTO;

interface CalculateSalary
{
    public function execute(CalculateSalaryQuery $query): SalaryResultDTO;
}
