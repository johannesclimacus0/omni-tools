<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\Commands\ImportAccountHomeworkCommand;

interface ImportAccountHomework
{
    public function execute(ImportAccountHomeworkCommand $command): void;
}
