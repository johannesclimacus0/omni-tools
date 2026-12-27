<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Queue;

use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskDispatcher;
use OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\In\Jobs\ExecuteTaskJob;

class LaravelTaskDispatcher implements TaskDispatcher
{
    public function dispatch(int $runId): void
    {
        ExecuteTaskJob::dispatch($runId)
            ->onQueue('default')
            ->onConnection('redis')
            ->afterCommit();
    }
}
