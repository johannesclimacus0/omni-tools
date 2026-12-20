<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\Out;

use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationPageDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationsQuery;

interface SalaryCalculationRepository
{
    public function create(int $userId, SalaryCalculationSnapshotDTO $snapshot): int;

    public function findPage(GetSalaryCalculationsQuery $query): SalaryCalculationPageDTO;

    public function findById(int $userId, int $id): ?SavedSalaryCalculationDTO;

    public function delete(int $userId, int $id): bool;
}
