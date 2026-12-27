<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Infrastructure\Adapters\In\Queue\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use OmniTools\Modules\Synchronization\Application\Commands\ExecuteSynchronizationCommand;
use OmniTools\Modules\Synchronization\Application\Commands\StartSynchronizationCommand;
use OmniTools\Modules\Synchronization\Application\Ports\In\ExecuteSynchronization;

class SynchronizationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(
        public readonly int $runId
    ){}

    public function handle(ExecuteSynchronization $handler): void
    {
        $handler->execute(new ExecuteSynchronizationCommand($this->runId));
    }
}
