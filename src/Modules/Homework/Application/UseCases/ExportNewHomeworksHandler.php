<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\Actions\BuildHomeworkArchiveAction;
use OmniTools\Modules\Homework\Application\Commands\ExportNewHomeworksCommand;
use OmniTools\Modules\Homework\Application\DTO\ArchiveResultDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItemDTO;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\In\ExportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;

final readonly class ExportNewHomeworksHandler implements ExportNewHomeworks
{
    public function __construct(
        private GetNewHomeworks $getNewHomeworks,
        private BuildHomeworkArchiveAction $buildHomeworkArchive,
    ) {}

    public function execute(ExportNewHomeworksCommand $command): ArchiveResultDTO
    {
        $homeworks = $this->getNewHomeworks->execute($command->sessionId);

        $homeworksById = [];

        foreach ($homeworks as $homework) {
            $id = $homework->submission->id;

            if ($id !== null) {
                $homeworksById[$id] = $homework;
            }
        }

        $ids = $command->submissionIds === null
            ? array_keys($homeworksById)
            : array_values(array_unique($command->submissionIds));

        if ($ids === []) {
            throw new HomeworkExportException('No new homeworks selected.');
        }

        $items = [];

        foreach ($ids as $id) {
            $homework = $homeworksById[$id] ?? null;

            if ($homework === null) {
                throw new HomeworkExportException('Selected homework is unavailable.');
            }

            $items[] = new HomeworkExportItemDTO(
                taskId: $homework->taskId,
                subjectId: $homework->subjectId,
                subjectName: $homework->subjectName,
                title: $homework->title,
                issuedAt: $homework->issuedAt,
                submission: $homework->submission,
            );
        }

        return $this->buildHomeworkArchive->execute(
            items: $items,
            archiveFilename: 'new-homeworks.zip',
        );
    }
}
