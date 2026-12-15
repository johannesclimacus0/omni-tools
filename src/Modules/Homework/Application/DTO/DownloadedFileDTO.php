<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class DownloadedFileDTO
{
    public function __construct(
        public string $path,
        public string $filename,
        public string $mimeType,
        public int $size,
    ) {}
}
