<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Actions;

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntry;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResult;
use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItem;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\FileDownloader;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;

final readonly class BuildHomeworkArchive
{
    private const int MAX_FILES = 100;

    private const int MAX_TOTAL_SIZE = 250 * 1024 * 1024;

    public function __construct(
        private FileDownloader $fileDownloader,
        private GenerateHomeworkFilename $generateHomeworkFilename,
        private ArchiveBuilder $archiveBuilder,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    /**
     * @param  list<HomeworkExportItem>  $items
     */
    public function execute(array $items, string $archiveFilename): ArchiveResult
    {
        $items = array_values(array_filter(
            $items,
            static fn (HomeworkExportItem $item): bool => $item->submission->hasFile(),
        ));

        if ($items === []) {
            throw new HomeworkExportException('Selected homeworks contain no files.');
        }

        if (count($items) > self::MAX_FILES) {
            throw new HomeworkExportException('Too many files selected for export.');
        }

        $entries = [];
        $temporaryPaths = [];
        $usedFilenames = [];
        $totalSize = 0;

        try {
            foreach ($items as $item) {
                $url = $item->submission->fileUrl;

                if ($url === null || $url === '') {
                    continue;
                }

                $file = $this->fileDownloader->download($url);

                $temporaryPaths[] = $file->path;

                $totalSize += $file->size;

                if ($totalSize > self::MAX_TOTAL_SIZE) {
                    throw new HomeworkExportException('Total export size limit exceeded.');
                }

                $filename = $this->generateHomeworkFilename->execute(
                    $item->issuedAt,
                    $item->submission,
                    $file,
                );

                $filename = $this->uniqueFilename($filename, $usedFilenames);

                $usedFilenames[mb_strtolower($filename, 'UTF-8')] = true;

                $entries[] = new ArchiveEntry(path: $file->path, filename: $filename);
            }

            return $this->archiveBuilder->build(
                entries: $entries,
                filename: $archiveFilename
            );
        } finally {
            foreach ($temporaryPaths as $path) {
                $this->temporaryFileCleaner->delete($path);
            }
        }
    }

    /**
     * @param  array<string, true>  $usedFilenames
     */
    private function uniqueFilename(string $filename, array $usedFilenames): string
    {
        if (! isset($usedFilenames[mb_strtolower($filename, 'UTF-8')])) {
            return $filename;
        }

        $extension = '';

        if (preg_match('/\.[A-Za-z0-9]{1,12}\z/', $filename, $matches) === 1) {
            $extension = $matches[0];
        }

        $basename = $extension === ''
            ? $filename
            : substr($filename, 0, -strlen($extension));

        $index = 2;

        do {
            $candidate = sprintf(
                '%s_%d%s',
                $basename,
                $index++,
                $extension,
            );
        } while (isset(
            $usedFilenames[mb_strtolower($candidate, 'UTF-8')]
        ));

        return $candidate;
    }
}
