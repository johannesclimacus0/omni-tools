<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use OmniTools\Modules\Homework\Application\DTO\TemporaryFileDTO;

interface TemporaryFileWriter
{
    public function write(string $content): TemporaryFileDTO;
}
