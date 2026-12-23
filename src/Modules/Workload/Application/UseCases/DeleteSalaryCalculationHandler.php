<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\DeleteSalaryCalculationCommand;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationNotFoundException;
use OmniTools\Modules\Workload\Application\Ports\In\DeleteSalaryCalculation;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;

final readonly class DeleteSalaryCalculationHandler implements DeleteSalaryCalculation
{
    public function __construct(
        private SalaryCalculationRepository $repository,
    ) {}

    public function execute(DeleteSalaryCalculationCommand $command): void
    {
        if (! $this->repository->delete($command->userId, $command->id)) {
            throw new SalaryCalculationNotFoundException('Salary calculation not found.');
        }
    }
}
