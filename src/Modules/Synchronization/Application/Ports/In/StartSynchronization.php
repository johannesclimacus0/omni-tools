<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\Ports\In;

use OmniTools\Modules\Synchronization\Application\Commands\StartSynchronizationCommand;

interface StartSynchronization
{
    public function execute(StartSynchronizationCommand $command): int;
}
