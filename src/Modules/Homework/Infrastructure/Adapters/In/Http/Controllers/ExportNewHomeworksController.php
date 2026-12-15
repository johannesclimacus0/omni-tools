<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use OmniTools\Modules\Homework\Application\Commands\ExportNewHomeworksCommand;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Application\Ports\In\ExportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\ExportNewHomeworksRequest;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final readonly class ExportNewHomeworksController
{
    public function __construct(
        private ExportNewHomeworks $exportNewHomeworks,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    public function __invoke(ExportNewHomeworksRequest $request): BinaryFileResponse|JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId) || $sessionId === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        try {
            $archive = $this->exportNewHomeworks->execute(
                new ExportNewHomeworksCommand(
                    sessionId: $sessionId,
                    submissionIds: $request->submissionIds(),
                ),
            );
        } catch (HomeworkExportException|InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        } catch (ConnectionException|RuntimeException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Failed to export new homeworks.',
            ], 502);
        }

        try {
            return response()
                ->download(
                    $archive->path,
                    $archive->filename,
                    [
                        'Content-Type' => 'application/zip',
                        'Cache-Control' => 'private, no-store',
                    ],
                )
                ->deleteFileAfterSend(true);
        } catch (Throwable $exception) {
            $this->temporaryFileCleaner->delete(
                $archive->path,
            );

            throw $exception;
        }
    }
}
