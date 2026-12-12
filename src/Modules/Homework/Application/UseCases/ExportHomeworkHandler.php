<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\Actions\GenerateHomeworkFilename;
use OmniTools\Modules\Homework\Application\DTO\ArchiveEntry;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResult;
use OmniTools\Modules\Homework\Application\DTO\ExportHomeworkCommand;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTask;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\In\ExportHomework;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\FileDownloader;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;

final readonly class ExportHomeworkHandler implements ExportHomework
{
    private const int MAX_TASKS = 50;

    private const int MAX_FILES = 100;

    private const int MAX_TOTAL_SIZE = 250 * 1024 * 1024;

    public function __construct(
        private GetHomework $getHomework,
        private FileDownloader $fileDownloader,
        private GenerateHomeworkFilename $generateHomeworkFilename,
        private ArchiveBuilder $archiveBuilder,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    public function execute(ExportHomeworkCommand $command): ArchiveResult
    {
        $tasks = $this->selectTasks($command);

        $this->validateFileCount($tasks);

        $entries = [];
        $temporaryPaths = [];
        $usedFilenames = [];
        $totalSize = 0;

        try {
            foreach ($tasks as $task) {
                foreach ($task->submissions as $submission) {
                    if ($submission->fileUrl === null || $submission->fileUrl === '') {
                        continue;
                    }

                    $file = $this->fileDownloader->download($submission->fileUrl);

                    $temporaryPaths[] = $file->path;

                    $totalSize += $file->size;

                    if ($totalSize > self::MAX_TOTAL_SIZE) {
                        throw new HomeworkExportException('Total export size limit exceeded.');
                    }

                    $filename = $this->generateHomeworkFilename->execute($task, $submission, $file);

                    $filename = $this->uniqueFilename($filename, $usedFilenames);

                    $usedFilenames[mb_strtolower($filename, 'UTF-8')] = true;

                    $entries[] = new ArchiveEntry(
                        path: $file->path,
                        filename: $filename,
                    );
                }
            }

            return $this->archiveBuilder->build(
                entries: $entries,
                filename: sprintf(
                    'homeworks-%d-%d.zip',
                    $command->query->groupId,
                    $command->query->subjectId,
                ),
            );
        } finally {
            foreach ($temporaryPaths as $path) {
                $this->temporaryFileCleaner->delete($path);
            }
        }
    }

    /**
     * @return list<HomeworkTask>
     */
    private function selectTasks(ExportHomeworkCommand $command): array
    {
        $taskIds = array_values(array_unique($command->taskIds));

        if ($taskIds === []) {
            throw new HomeworkExportException('No homework tasks selected.');
        }

        if (count($taskIds) > self::MAX_TASKS) {
            throw new HomeworkExportException('Too many homework tasks selected.');
        }

        foreach ($taskIds as $taskId) {
            if ($taskId <= 0) {
                throw new HomeworkExportException('Invalid homework task ID.');
            }
        }

        $availableTasks = $this->getHomework->execute($command->query);

        $tasksById = [];

        foreach ($availableTasks as $task) {
            $tasksById[$task->id] = $task;
        }

        $selectedTasks = [];

        foreach ($taskIds as $taskId) {
            $task = $tasksById[$taskId] ?? null;

            if ($task === null || $task->groupId !== $command->query->groupId) {
                throw new HomeworkExportException('Selected homework task is unavailable.');
            }

            $selectedTasks[] = $task;
        }

        return $selectedTasks;
    }

    /**
     * @param  list<HomeworkTask>  $tasks
     */
    private function validateFileCount(array $tasks): void
    {
        $count = 0;

        foreach ($tasks as $task) {
            foreach ($task->submissions as $submission) {
                if ($submission->hasFile()) {
                    $count++;
                }
            }
        }

        if ($count === 0) {
            throw new HomeworkExportException('Selected homework tasks contain no files.');
        }

        if ($count > self::MAX_FILES) {
            throw new HomeworkExportException('Too many files selected for export.');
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

        $basename = $extension === '' ? $filename : substr($filename, 0, -strlen($extension));

        $index = 2;

        do {
            $candidate = sprintf(
                '%s_%d%s',
                $basename,
                $index++,
                $extension,
            );
        } while (isset($usedFilenames[mb_strtolower($candidate, 'UTF-8')]));

        return $candidate;
    }
}
