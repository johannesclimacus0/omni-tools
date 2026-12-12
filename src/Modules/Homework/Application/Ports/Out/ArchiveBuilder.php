<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntry;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResult;

interface ArchiveBuilder
{
    /**
     * @param  list<ArchiveEntry>  $entries
     */
    public function build(array $entries, string $filename): ArchiveResult;
}
