<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\Out;

use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;

interface ReportGateway
{
    public function getReport(ReportQuery $query): ReportDTO;
}
