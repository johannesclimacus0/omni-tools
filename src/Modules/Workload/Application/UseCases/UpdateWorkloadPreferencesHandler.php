<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\UpdateWorkloadPreferencesCommand;
use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Modules\Workload\Application\Ports\In\UpdateWorkloadPreferences;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadPreferencesRepository;

final readonly class UpdateWorkloadPreferencesHandler implements UpdateWorkloadPreferences
{
    public function __construct(
        private WorkloadPreferencesRepository $repository,
    ) {}

    public function execute(UpdateWorkloadPreferencesCommand $command): WorkloadPreferencesDTO
    {
        $this->repository->save(
            $command->userId,
            $command->preferences,
        );

        return $command->preferences;
    }
}
