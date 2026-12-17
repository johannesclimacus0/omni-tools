<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\Commands\ExportNewHomeworksCommand;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;

interface ExportNewHomeworks
{
    public function execute(ExportNewHomeworksCommand $command): ArchiveResultDTO;
}
