<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Ports\In;

use OmniTools\Modules\BackgroundTasks\Application\Commands\ExecuteTaskCommand;

interface ExecuteTask
{
    public function execute(ExecuteTaskCommand $command): void;
}
