<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use DateTimeImmutable;
use OmniTools\Modules\Homework\Application\DTO\HomeworkObservationDTO;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

interface HomeworkRepository
{
    /** @param list<HomeworkObservationDTO> $observations */
    public function recordObservations(OmniAccountIdentityDTO $account, array $observations, DateTimeImmutable $retrievedAt): void;
}
