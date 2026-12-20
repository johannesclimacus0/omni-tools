<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Modules\Workload\Application\Ports\In\GetWorkloadPreferences;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadPreferencesRepository;
use OmniTools\Modules\Workload\Application\Queries\GetWorkloadPreferencesQuery;

final readonly class GetWorkloadPreferencesHandler implements GetWorkloadPreferences
{
    public function __construct(
        private WorkloadPreferencesRepository $repository,
    ) {}

    public function execute(GetWorkloadPreferencesQuery $query): WorkloadPreferencesDTO
    {
        return $this->repository->findByUser($query->userId) ?? WorkloadPreferencesDTO::defaults();
    }
}
