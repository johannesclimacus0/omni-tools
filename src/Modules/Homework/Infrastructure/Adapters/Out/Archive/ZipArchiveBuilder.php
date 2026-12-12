<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Archive;

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntry;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResult;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use RuntimeException;
use Throwable;
use ZipArchive;

final readonly class ZipArchiveBuilder implements ArchiveBuilder
{
    public function __construct(
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    /**
     * @param  list<ArchiveEntry>  $entries
     */
    public function build(array $entries, string $filename): ArchiveResult
    {
        if ($entries === []) {
            throw new RuntimeException('Cannot create an empty archive.');
        }

        $path = tempnam(sys_get_temp_dir(), 'omni-archive-');

        if ($path === false) {
            throw new RuntimeException('Failed to create temporary archive.');
        }

        try {
            $this->writeArchive($path, $entries);

            clearstatcache(true, $path);

            $size = filesize($path);

            if ($size === false) {
                throw new RuntimeException(
                    'Failed to determine archive size.',
                );
            }

            return new ArchiveResult(
                path: $path,
                filename: $filename,
                size: $size,
                fileCount: count($entries),
            );
        } catch (Throwable $exception) {
            $this->temporaryFileCleaner->delete($path);

            throw $exception;
        }
    }

    /**
     * @param  list<ArchiveEntry>  $entries
     */
    private function writeArchive(string $path, array $entries): void
    {
        $zip = new ZipArchive;

        $result = $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        if ($result !== true) {
            throw new RuntimeException('Failed to open ZIP archive.');
        }

        $usedFilenames = [];

        try {
            foreach ($entries as $entry) {
                $this->validateEntry($entry);

                $key = mb_strtolower($entry->filename, 'UTF-8');

                if (isset($usedFilenames[$key])) {
                    throw new RuntimeException('Duplicate archive entry.');
                }

                if (! $zip->addFile(
                    $entry->path,
                    $entry->filename,
                    flags: ZipArchive::FL_ENC_UTF_8,
                )) {
                    throw new RuntimeException('Failed to add file to archive.');
                }

                $usedFilenames[$key] = true;
            }

            if (! $zip->close()) {
                throw new RuntimeException('Failed to finalize ZIP archive.');
            }
        } catch (Throwable $exception) {
            try {
                $zip->unchangeAll();
                $zip->close();
            } catch (Throwable) {
            }

            throw $exception;
        }
    }

    private function validateEntry(ArchiveEntry $entry): void
    {
        if (! is_file($entry->path) || ! is_readable($entry->path)) {
            throw new RuntimeException('Archive source file is unavailable.');
        }

        if (
            $entry->filename === ''
            || $entry->filename === '.'
            || $entry->filename === '..'
            || str_contains($entry->filename, '/')
            || str_contains($entry->filename, '\\')
            || preg_match(
                '/[\x00-\x1F\x7F<>:"|?*]/',
                $entry->filename,
            ) !== 0
            || ! mb_check_encoding($entry->filename, 'UTF-8')
        ) {
            throw new RuntimeException('Invalid archive entry filename.');
        }
    }
}
