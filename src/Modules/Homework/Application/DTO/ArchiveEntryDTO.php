<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class ArchiveEntry
{
    public function __construct(
        public string $path,
        public string $archivePath,
    ) {}
}
