<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\Ports\Out;

use DateTimeImmutable;
use OmniTools\Modules\Synchronization\Domain\Entities\SynchronizationRun;

interface SynchronizationRunRepository
{
    public function tryStart(int $id, DateTimeImmutable $now, DateTimeImmutable $attemptExpiresAt): ?SynchronizationRun;

    public function create(SynchronizationRun $run): SynchronizationRun;

    public function findById(int $id): ?SynchronizationRun;

    public function save(SynchronizationRun $run): void;

    public function recoverExpiredAttempt(int $id, DateTimeImmutable $now): bool;
}
