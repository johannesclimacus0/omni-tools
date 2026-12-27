<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Ports\In;

use OmniTools\Modules\BackgroundTasks\Application\Commands\StartTaskCommand;

interface StartTask
{
    public function execute(StartTaskCommand $command): int;
}
