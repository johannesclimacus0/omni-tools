<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Commands;

use OmniTools\Modules\Workload\Application\Queries\CalculateHistoricalSalaryQuery;

final readonly class CalculateAndSaveHistoricalSalaryCommand
{
    public function __construct(
        public CalculateHistoricalSalaryQuery $query,
    ) {}
}
