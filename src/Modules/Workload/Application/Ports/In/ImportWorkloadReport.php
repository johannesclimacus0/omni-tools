<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Queries\ReportQuery;

interface ImportWorkloadReport
{
    public function execute(ReportQuery $query): void;
}
