<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Ports\Out;

use DateTimeImmutable;
use OmniTools\Modules\BackgroundTasks\Domain\Entities\TaskRun;

interface TaskRunRepository
{
    public function create(TaskRun $run): TaskRun;

    public function findById(int $id): ?TaskRun;

    public function tryStart(int $id, DateTimeImmutable $now, DateTimeImmutable $attemptExpiresAt): ?TaskRun;

    public function save(TaskRun $run): void;
}
