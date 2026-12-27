<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Infrastructure\Adapters\Out\Queue;

use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationDispatcher;
use OmniTools\Modules\Synchronization\Infrastructure\Adapters\In\Queue\Jobs\SynchronizationJob;

class LaravelSynchronizationDispatcher implements SynchronizationDispatcher
{

    public function dispatch(int $runId): void
    {
        SynchronizationJob::dispatch($runId)
            ->onQueue('default')
            ->onConnection('redis')
            ->afterCommit();
    }
}
