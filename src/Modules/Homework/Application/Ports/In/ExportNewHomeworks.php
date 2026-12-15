<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;
use OmniTools\Modules\Homework\Application\DTO\ExportNewHomeworksCommand;

interface ExportNewHomeworks
{
    public function execute(ExportNewHomeworksCommand $command): ArchiveResultDTO;
}
