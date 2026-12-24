<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\Out;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

interface WorkloadReportRepository
{
    public function recordObservation(OmniAccountIdentityDTO $account, ReportDTO $report, DateTimeImmutable $retrievedAt): void;
}
