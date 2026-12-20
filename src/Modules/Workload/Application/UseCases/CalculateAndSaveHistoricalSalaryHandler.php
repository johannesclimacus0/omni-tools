<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\CalculateAndSaveHistoricalSalaryCommand;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateAndSaveHistoricalSalary;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateHistoricalSalary;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Application\Services\SalaryCalculationSnapshotFactory;

final readonly class CalculateAndSaveHistoricalSalaryHandler implements CalculateAndSaveHistoricalSalary
{
    public function __construct(
        private CalculateHistoricalSalary $calculateHistoricalSalary,
        private SalaryCalculationSnapshotFactory $factory,
        private SalaryCalculationRepository $repository,
    ) {}

    public function execute(CalculateAndSaveHistoricalSalaryCommand $command): int
    {
        $result = $this->calculateHistoricalSalary->execute($command->query);

        $snapshot = $this->factory->fromHistorical($result);

        return $this->repository->create(
            $command->query->userId,
            $snapshot,
        );
    }
}
