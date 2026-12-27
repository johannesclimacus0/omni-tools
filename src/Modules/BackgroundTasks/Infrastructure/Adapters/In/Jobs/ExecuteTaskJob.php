<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\In\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use OmniTools\Modules\BackgroundTasks\Application\Commands\ExecuteTaskCommand;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\ExecuteTask;

class ExecuteTaskJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(
        public readonly int $runId
    ) {}

    public function handle(ExecuteTask $handler): void
    {
        $handler->execute(new ExecuteTaskCommand($this->runId));
    }
}
