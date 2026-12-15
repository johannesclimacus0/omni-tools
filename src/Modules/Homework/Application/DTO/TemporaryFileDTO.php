<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

final readonly class TemporaryFileDTO
{
    public function __construct(
        public string $path,
        public int $size,
    ) {}
}
