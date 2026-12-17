<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntryDTO;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;

interface ArchiveBuilder
{
    /**
     * @param  list<ArchiveEntryDTO>  $entries
     */
    public function build(array $entries, string $filename): ArchiveResultDTO;
}
