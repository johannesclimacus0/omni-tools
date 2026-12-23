<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Commands;

use OmniTools\Modules\Workload\Application\Queries\CalculateSalaryQuery;

final readonly class CalculateAndSaveSalaryCommand
{
    public function __construct(
        public int $userId,
        public CalculateSalaryQuery $query,
    ) {}
}
