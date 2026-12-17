<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use OmniTools\Modules\Homework\Application\Commands\ExportNewHomeworksCommand;
use OmniTools\Modules\Homework\Application\Ports\In\ExportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\ExportNewHomeworksRequest;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final readonly class ExportNewHomeworksController
{
    public function __construct(
        private ExportNewHomeworks $exportNewHomeworks,
        private TemporaryFileCleaner $temporaryFileCleaner,
    ) {}

    public function __invoke(ExportNewHomeworksRequest $request): BinaryFileResponse
    {
        $archive = $this->exportNewHomeworks->execute(
            new ExportNewHomeworksCommand(
                sessionId: OmniSessionResolver::requireId($request),
                submissionIds: $request->submissionIds(),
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
