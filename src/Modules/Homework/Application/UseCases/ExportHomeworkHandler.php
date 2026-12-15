<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\Actions\BuildHomeworkArchiveAction;
use OmniTools\Modules\Homework\Application\Commands\ExportHomeworkCommand;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItemDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\In\ExportHomework;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;

final readonly class ExportHomeworkHandler implements ExportHomework
{
    private const int MAX_TASKS = 50;

    public function __construct(
        private GetHomework $getHomework,
        private BuildHomeworkArchiveAction $buildHomeworkArchive,
    ) {}

    public function execute(ExportHomeworkCommand $command): ArchiveResultDTO
    {
        $tasks = $this->selectTasks($command);

        $items = [];

        foreach ($tasks as $task) {
            foreach ($task->submissions as $submission) {
                $items[] = new HomeworkExportItemDTO(
                    taskId: $task->id,
                    subjectId: $command->query->subjectId,
                    subjectName: sprintf('Предмет %d', $command->query->subjectId),
                    title: $task->title,
                    issuedAt: $task->date,
                    submission: $submission,
                );
            }
        }

        return $this->buildHomeworkArchive->execute(
            items: $items,
            archiveFilename: sprintf(
                'homeworks-%d-%d.zip',
                $command->query->groupId,
                $command->query->subjectId,
            ),
        );
    }

    /**
     * @return list<HomeworkTaskDTO>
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
}
