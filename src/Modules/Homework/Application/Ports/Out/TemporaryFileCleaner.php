<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

interface TemporaryFileCleaner
{
    public function delete(string $path): void;
}
