<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\CalculateAndSaveSalaryCommand;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateAndSaveSalary;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Application\Services\SalaryCalculationSnapshotFactory;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;

final readonly class CalculateAndSaveSalaryHandler implements CalculateAndSaveSalary
{
    public function __construct(
        private CalculateSalary $calculateSalary,
        private SalaryCalculationSnapshotFactory $factory,
        private SalaryCalculationRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    public function execute(CalculateAndSaveSalaryCommand $command): int
    {
        $this->validator->validateUserId($command->userId);

        $result = $this->calculateSalary->execute($command->query);

        $snapshot = $this->factory->fromManual($result);

        return $this->repository->create(
            $command->userId,
            $snapshot,
        );
    }
}
