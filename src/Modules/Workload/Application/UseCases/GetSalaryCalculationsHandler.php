<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationPageDTO;
use OmniTools\Modules\Workload\Application\Ports\In\GetSalaryCalculations;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationsQuery;

final readonly class GetSalaryCalculationsHandler implements GetSalaryCalculations
{
    public function __construct(
        private SalaryCalculationRepository $repository,
    ) {}

    public function execute(GetSalaryCalculationsQuery $query): SalaryCalculationPageDTO
    {
        return $this->repository->findPage($query);
    }
}
