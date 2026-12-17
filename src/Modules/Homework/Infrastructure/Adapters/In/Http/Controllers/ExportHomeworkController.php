<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use OmniTools\Modules\Homework\Application\Commands\ExportHomeworkCommand;
use OmniTools\Modules\Homework\Application\Ports\In\ExportHomework;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\ExportHomeworkRequest;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final readonly class ExportHomeworkController
{
    public function __construct(
        private ExportHomework $exportHomework,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    public function __invoke(ExportHomeworkRequest $request): BinaryFileResponse
    {
        $archive = $this->exportHomework->execute(
            new ExportHomeworkCommand(
                query: new HomeworkQuery(
                    sessionId: OmniSessionResolver::requireId($request),
                    groupId: $request->integer('groupId'),
                    subjectId: $request->integer('subjectId'),
                    limit: $request->integer('limit', HomeworkQuery::DEFAULT_LIMIT),
                    offset: $request->integer('offset', HomeworkQuery::DEFAULT_OFFSET),
                ),
                taskIds: $request->taskIds(),
            ),
        );

        try {
            return response()->download(
                $archive->path,
                $archive->filename,
                [
                    'Content-Type' => 'application/zip',
                    'Cache-Control' => 'private, no-store',
                ],
            )->deleteFileAfterSend();
        } catch (Throwable $exception) {
            $this->temporaryFileCleaner->delete($archive->path);

            throw $exception;
        }
    }
}
