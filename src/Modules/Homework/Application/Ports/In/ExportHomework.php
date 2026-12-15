<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;
use OmniTools\Modules\Homework\Application\DTO\ExportHomeworkCommand;

interface ExportHomework
{
    public function execute(ExportHomeworkCommand $command): ArchiveResultDTO;
}
