<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\HistoricalSalaryResultDTO;
use OmniTools\Modules\Workload\Application\Queries\CalculateHistoricalSalaryQuery;

interface CalculateHistoricalSalary
{
    public function execute(
        CalculateHistoricalSalaryQuery $query,
    ): HistoricalSalaryResultDTO;
}
