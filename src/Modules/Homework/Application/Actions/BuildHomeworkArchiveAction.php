<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Actions;

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntryDTO;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItemDTO;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\FileDownloader;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileWriter;

final readonly class BuildHomeworkArchiveAction
{
    private const int MAX_SUBMISSIONS = 100;

    private const int MAX_ARCHIVE_ENTRIES = 200;

    private const int MAX_TOTAL_SIZE = 250 * 1024 * 1024;

    public function __construct(
        private FileDownloader $fileDownloader,
        private GenerateHomeworkPathAction $generateHomeworkPath,
        private GenerateHomeworkAnswerAction $generateHomeworkAnswer,
        private ResolveHomeworkArchivePathsAction $resolveHomeworkArchivePaths,
        private TemporaryFileWriter $temporaryFileWriter,
        private ArchiveBuilder $archiveBuilder,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    /**
     * @param  list<HomeworkExportItemDTO>  $items
     */
    public function execute(array $items, string $archiveFilename): ArchiveResultDTO
    {
        $items = array_values(array_filter(
            $items,
            static fn (HomeworkExportItemDTO $item): bool => $item->submission->isSubmitted(),
        ));

        $this->validateItems($items);

        $resolved = $this->resolveHomeworkArchivePaths->execute($items);

        $entries = [];
        $temporaryPaths = [];
        $usedPaths = [];
        $totalSize = 0;
        $planned = [];

        foreach ($resolved as $entry) {
            $planned[] = [
                'item' => $entry['item'],
                'directory' => $entry['directory'],
                'answerPath' => $this->reserveArchivePath(
                    $entry['directory'].'/answer.txt',
                    $usedPaths,
                ),
            ];
        }

        try {
            foreach ($planned as $entry) {
                $item = $entry['item'];
                $submission = $item->submission;

                $answer = $this->temporaryFileWriter->write(
                    $this->generateHomeworkAnswer->execute($item),
                );

                $temporaryPaths[] = $answer->path;

                $totalSize = $this->validateTotalSize(
                    $totalSize + $answer->size,
                );

                $entries[] = new ArchiveEntryDTO(
                    path: $answer->path,
                    archivePath: $entry['answerPath'],
                );

                $url = $submission->fileUrl;

                if ($url === null || $url === '') {
                    continue;
                }

                $file = $this->fileDownloader->download($url);

                $temporaryPaths[] = $file->path;

                $totalSize = $this->validateTotalSize(
                    $totalSize + $file->size,
                );

                $archivePath = $this->reserveArchivePath(
                    $entry['directory'].'/'.$this->generateHomeworkPath->filename($file->filename),
                    $usedPaths,
                );

                $entries[] = new ArchiveEntryDTO(
                    path: $file->path,
                    archivePath: $archivePath,
                );
            }

            return $this->archiveBuilder->build(
                entries: $entries,
                filename: $archiveFilename,
            );
        } finally {
            foreach ($temporaryPaths as $path) {
                $this->temporaryFileCleaner->delete($path);
            }
        }
    }

    /**
     * @param  list<HomeworkExportItemDTO>  $items
     */
    private function validateItems(array $items): void
    {
        if ($items === []) {
            throw new HomeworkExportException('No submitted homeworks selected.');
        }

        if (count($items) > self::MAX_SUBMISSIONS) {
            throw new HomeworkExportException('Too many homework submissions selected.');
        }

        $entryCount = count($items);

        foreach ($items as $item) {
            if ($item->submission->hasFile()) {
                $entryCount++;
            }
        }

        if ($entryCount > self::MAX_ARCHIVE_ENTRIES) {
            throw new HomeworkExportException('Too many archive entries.');
        }
    }

    private function validateTotalSize(int $size): int
    {
        if ($size > self::MAX_TOTAL_SIZE) {
            throw new HomeworkExportException('Total export size limit exceeded.');
        }

        return $size;
    }

    /**
     * @param  array<string, true>  $usedPaths
     */
    private function reserveArchivePath(string $path, array &$usedPaths): string
    {
        $candidate = $path;

        $extension = '';

        if (preg_match('/\.[A-Za-z0-9]{1,12}\z/', $path, $matches) === 1) {
            $extension = $matches[0];
        }

        $basename = $extension === ''
            ? $path
            : substr($path, 0, -strlen($extension));

        $index = 2;

        while (isset($usedPaths[mb_strtolower($candidate, 'UTF-8')])) {
            $candidate = sprintf(
                '%s_%d%s',
                $basename,
                $index++,
                $extension,
            );
        }

        $usedPaths[mb_strtolower($candidate, 'UTF-8')] = true;

        return $candidate;
    }
}
