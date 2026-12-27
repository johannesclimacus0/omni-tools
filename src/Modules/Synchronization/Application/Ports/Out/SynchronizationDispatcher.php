<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\Ports\Out;

interface SynchronizationDispatcher
{
    public function dispatch(int $runId): void;
}
