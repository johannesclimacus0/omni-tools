<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\Out;

use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationSnapshotDTO;

interface SalaryCalculationRepository
{
    public function create(int $userId, SalaryCalculationSnapshotDTO $snapshot): int;
}
