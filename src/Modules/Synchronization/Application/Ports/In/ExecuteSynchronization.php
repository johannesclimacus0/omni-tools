<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\Ports\In;

use OmniTools\Modules\Synchronization\Application\Commands\ExecuteSynchronizationCommand;

interface ExecuteSynchronization
{
    public function execute(ExecuteSynchronizationCommand $command): void;
}
