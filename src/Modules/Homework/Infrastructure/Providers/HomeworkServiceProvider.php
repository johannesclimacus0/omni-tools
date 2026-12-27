<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandler;
use OmniTools\Modules\Homework\Application\Ports\In\ExportHomework;
use OmniTools\Modules\Homework\Application\Ports\In\ExportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\In\ImportAccountHomework;
use OmniTools\Modules\Homework\Application\Ports\In\ImportHomework;
use OmniTools\Modules\Homework\Application\Ports\In\ImportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\In\StartHomeworkImport;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\FileDownloader;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkRepository;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileWriter;
use OmniTools\Modules\Homework\Application\UseCases\ExportHomeworkHandler;
use OmniTools\Modules\Homework\Application\UseCases\ExportNewHomeworksHandler;
use OmniTools\Modules\Homework\Application\UseCases\GetHomeworkHandler;
use OmniTools\Modules\Homework\Application\UseCases\GetNewHomeworksHandler;
use OmniTools\Modules\Homework\Application\UseCases\ImportAccountHomeworkHandler;
use OmniTools\Modules\Homework\Application\UseCases\ImportHomeworkHandler;
use OmniTools\Modules\Homework\Application\UseCases\ImportNewHomeworksHandler;
use OmniTools\Modules\Homework\Application\UseCases\StartHomeworkImportHandler;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\BackgroundTasks\ImportHomeworkTaskHandler;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Archive\ZipArchiveBuilder;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Filesystem\LocalTemporaryFileCleaner;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Filesystem\LocalTemporaryFileWriter;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\OmniHomeworkGatewayAdapter;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\OmniFileDownloader;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Persistence\Postgres\PostgresHomeworkRepository;

final class HomeworkServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StartHomeworkImport::class, StartHomeworkImportHandler::class);
        $this->app->bind(ImportAccountHomework::class, ImportAccountHomeworkHandler::class);
        $this->app->tag(ImportHomeworkTaskHandler::class, TaskHandler::class);
        $this->app->bind(GetHomework::class, GetHomeworkHandler::class);
        $this->app->bind(ImportHomework::class, ImportHomeworkHandler::class);
        $this->app->bind(ImportNewHomeworks::class, ImportNewHomeworksHandler::class);
        $this->app->bind(HomeworkRepository::class, PostgresHomeworkRepository::class);
        $this->app->bind(HomeworkGateway::class, OmniHomeworkGatewayAdapter::class);
        $this->app->bind(FileDownloader::class, OmniFileDownloader::class);
        $this->app->bind(ExportHomework::class, ExportHomeworkHandler::class);
        $this->app->bind(ArchiveBuilder::class, ZipArchiveBuilder::class);
        $this->app->bind(TemporaryFileCleaner::class, LocalTemporaryFileCleaner::class);
        $this->app->bind(GetNewHomeworks::class, GetNewHomeworksHandler::class);
        $this->app->bind(ExportNewHomeworks::class, ExportNewHomeworksHandler::class);
        $this->app->bind(TemporaryFileWriter::class, LocalTemporaryFileWriter::class);
    }
}
