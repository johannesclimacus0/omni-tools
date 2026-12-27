<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Ports\In;

use OmniTools\Modules\Schedule\Application\Commands\ImportAccountScheduleCommand;

interface StartScheduleImport
{
    public function execute(ImportAccountScheduleCommand $command): int;
}
