<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class ArchiveResultDTO
{
    public function __construct(
        public string $path,
        public string $filename,
        public int $size,
        public int $fileCount,
    ) {}
}
