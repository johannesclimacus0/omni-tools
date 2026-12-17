<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Filesystem;

use OmniTools\Modules\Homework\Application\DTO\TemporaryFileDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileWriter;
use OmniTools\Modules\Homework\Infrastructure\Exceptions\TemporaryFileException;
use Throwable;

final readonly class LocalTemporaryFileWriter implements TemporaryFileWriter
{
    public function __construct(
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    public function write(string $content): TemporaryFileDTO
    {
        $path = @tempnam(sys_get_temp_dir(), 'omni-answer-');

        if ($path === false) {
            throw new TemporaryFileException('Failed to create temporary file.');
        }

        try {
            $size = @file_put_contents($path, $content);

            if ($size === false || $size !== strlen($content)) {
                throw new TemporaryFileException('Failed to write temporary file.');
            }

            return new TemporaryFileDTO(path: $path, size: $size);
        } catch (Throwable $exception) {
            $this->temporaryFileCleaner->delete($path);

            throw $exception;
        }
    }
}
