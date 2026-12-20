<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\Out;

use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;

interface WorkloadPreferencesRepository
{
    public function findByUser(int $userId): ?WorkloadPreferencesDTO;

    public function save(int $userId, WorkloadPreferencesDTO $preferences): void;
}
