<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationNotFoundException;
use OmniTools\Modules\Workload\Application\Ports\In\GetSalaryCalculation;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationQuery;

final readonly class GetSalaryCalculationHandler implements GetSalaryCalculation
{
    public function __construct(
        private SalaryCalculationRepository $repository,
    ) {}

    public function execute(GetSalaryCalculationQuery $query): SavedSalaryCalculationDTO
    {
        return $this->repository->findById($query->userId, $query->id)
            ?? throw new SalaryCalculationNotFoundException('Salary calculation not found.');
    }
}
