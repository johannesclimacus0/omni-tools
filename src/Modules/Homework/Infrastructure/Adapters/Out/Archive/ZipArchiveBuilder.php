<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Archive;

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntryDTO;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Infrastructure\Exceptions\ArchiveException;
use Throwable;
use ZipArchive;

final readonly class ZipArchiveBuilder implements ArchiveBuilder
{
    public function __construct(
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    /** @param list<ArchiveEntryDTO> $entries */
    public function build(array $entries, string $filename): ArchiveResultDTO
    {
        if ($entries === []) {
            throw new ArchiveException('Archive entries are empty.');
        }

        $path = @tempnam(sys_get_temp_dir(), 'omni-archive-');

        if ($path === false) {
            throw new ArchiveException('Failed to create temporary archive.');
        }

        try {
            $this->writeArchive($path, $entries);

            clearstatcache(true, $path);

            $size = @filesize($path);

            if ($size === false) {
                throw new ArchiveException('Failed to determine archive size.');
            }

            return new ArchiveResultDTO(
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
     * @param  list<ArchiveEntryDTO>  $entries
     */
    private function writeArchive(string $path, array $entries): void
    {
        $zip = new ZipArchive;

        if (@$zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new ArchiveException('Failed to open ZIP archive.');
        }

        $usedFiles = [];
        $usedDirectories = [];

        try {
            foreach ($entries as $entry) {
                $this->validateEntry($entry);

                $this->registerArchivePath(
                    $entry->archivePath,
                    $usedFiles,
                    $usedDirectories,
                );

                if (! @$zip->addFile(
                    $entry->path,
                    $entry->archivePath,
                    flags: ZipArchive::FL_ENC_UTF_8,
                )) {
                    throw new ArchiveException('Failed to add file to archive.');
                }
            }

            if (! @$zip->close()) {
                throw new ArchiveException('Failed to finalize ZIP archive.');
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

    private function validateEntry(ArchiveEntryDTO $entry): void
    {
        if (! is_file($entry->path) || ! is_readable($entry->path)) {
            throw new ArchiveException('Archive source file is unavailable.');
        }

        $this->validateArchivePath($entry->archivePath);
    }

    private function validateArchivePath(string $path): void
    {
        if ($path === '' || ! mb_check_encoding($path, 'UTF-8')) {
            throw new ArchiveException('Invalid archive path.');
        }

        foreach (explode('/', $path) as $segment) {
            if (
                $segment === ''
                || $segment === '.'
                || $segment === '..'
                || preg_match('~[\x00-\x1F\x7F<>:"/\\\\|?*]~u', $segment) !== 0
                || rtrim($segment, ' .') !== $segment
            ) {
                throw new ArchiveException('Invalid archive path segment.');
            }

            if (preg_match('~\A(?:CON|PRN|AUX|NUL|COM[1-9¹²³]|LPT[1-9¹²³])(?: *\.|$)~iu',
                $segment,
            ) !== 0) {
                throw new ArchiveException('Reserved archive path segment.');
            }
        }
    }

    /**
     * @param  array<string, true>  $usedFiles
     * @param  array<string, true>  $usedDirectories
     */
    private function registerArchivePath(
        string $path,
        array &$usedFiles,
        array &$usedDirectories,
    ): void {
        $normalized = mb_strtolower($path, 'UTF-8');

        if (isset($usedFiles[$normalized]) || isset($usedDirectories[$normalized])) {
            throw new ArchiveException('Conflicting archive path.');
        }

        $segments = explode('/', $normalized);

        array_pop($segments);

        $directory = '';

        foreach ($segments as $segment) {
            $directory = $directory === ''
                ? $segment
                : $directory.'/'.$segment;

            if (isset($usedFiles[$directory])) {
                throw new ArchiveException('Archive directory conflicts with a file.');
            }

            $usedDirectories[$directory] = true;
        }

        $usedFiles[$normalized] = true;
    }
}
