<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Homework\Application\Commands\ExportHomeworkCommand;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\In\ExportHomework;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\ExportHomeworkRequest;
use OmniTools\Shared\Infrastructure\Http\Exceptions\ApiExceptionRenderer;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final readonly class ExportHomeworkController
{
    public function __construct(
        private ExportHomework $exportHomework,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    public function __invoke(ExportHomeworkRequest $request): BinaryFileResponse|JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId) || $sessionId === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        try {
            $archive = $this->exportHomework->execute(
                new ExportHomeworkCommand(
                    query: new HomeworkQuery(
                        sessionId: $sessionId,
                        groupId: $request->integer('groupId'),
                        subjectId: $request->integer('subjectId'),
                        limit: $request->integer('limit', 10),
                        offset: $request->integer('offset', 0),
                    ),
                    taskIds: $request->taskIds(),
                ),
            );
        } catch (HomeworkExportException|OmniException $exception) {
            throw $exception;
        } catch (RuntimeException $exception) {
            report($exception);

            return ApiExceptionRenderer::error(
                'Failed to export homework files.',
                'HOMEWORK_EXPORT_FAILED',
                502,
            );
        }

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
