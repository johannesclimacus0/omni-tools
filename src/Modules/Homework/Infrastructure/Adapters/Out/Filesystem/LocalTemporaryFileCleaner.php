<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Filesystem;

use Illuminate\Support\Facades\Log;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;

final class LocalTemporaryFileCleaner implements TemporaryFileCleaner
{
    public function delete(string $path): void
    {
        if (! is_file($path)) {
            return;
        }

        if (! @unlink($path)) {
            Log::warning('Failed to remove a temporary homework file.');
        }
    }
}
