<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use OmniTools\Modules\Homework\Application\Ports\In\ExportHomework;
use OmniTools\Modules\Homework\Application\Ports\In\ExportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\ArchiveBuilder;
use OmniTools\Modules\Homework\Application\Ports\Out\FileDownloader;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileWriter;
use OmniTools\Modules\Homework\Application\UseCases\ExportHomeworkHandler;
use OmniTools\Modules\Homework\Application\UseCases\ExportNewHomeworksHandler;
use OmniTools\Modules\Homework\Application\UseCases\GetHomeworkHandler;
use OmniTools\Modules\Homework\Application\UseCases\GetNewHomeworksHandler;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Archive\ZipArchiveBuilder;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Filesystem\LocalTemporaryFileCleaner;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Filesystem\LocalTemporaryFileWriter;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\OmniHomeworkGatewayAdapter;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\OmniFileDownloader;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;
use OmniTools\Modules\Integration\Application\UseCases\ConnectOmniHandler;
use OmniTools\Modules\Integration\Application\UseCases\DisconnectOmniHandler;
use OmniTools\Modules\Integration\Application\UseCases\GetOmniProfileHandler;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\OmniGatewayAdapter;
use OmniTools\Modules\Schedule\Application\Ports\In\GetSchedule;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\UseCases\GetScheduleHandler;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\OmniScheduleGatewayAdapter;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\UseCases\CalculateSalaryHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetReportHandler;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\OmniReportGatewayAdapter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OmniGateway::class, OmniGatewayAdapter::class);
        $this->app->bind(ConnectOmni::class, ConnectOmniHandler::class);
        $this->app->bind(GetOmniProfile::class, GetOmniProfileHandler::class);
        $this->app->bind(DisconnectOmni::class, DisconnectOmniHandler::class);

        $this->app->bind(ScheduleGateway::class, OmniScheduleGatewayAdapter::class);
        $this->app->bind(GetSchedule::class, GetScheduleHandler::class);

        $this->app->bind(GetHomework::class, GetHomeworkHandler::class);
        $this->app->bind(HomeworkGateway::class, OmniHomeworkGatewayAdapter::class);
        $this->app->bind(FileDownloader::class, OmniFileDownloader::class);
        $this->app->bind(ExportHomework::class, ExportHomeworkHandler::class);
        $this->app->bind(ArchiveBuilder::class, ZipArchiveBuilder::class);
        $this->app->bind(TemporaryFileCleaner::class, LocalTemporaryFileCleaner::class);
        $this->app->bind(GetNewHomeworks::class, GetNewHomeworksHandler::class);
        $this->app->bind(ExportNewHomeworks::class, ExportNewHomeworksHandler::class);
        $this->app->bind(TemporaryFileWriter::class, LocalTemporaryFileWriter::class);

        $this->app->bind(ReportGateway::class, OmniReportGatewayAdapter::class);
        $this->app->bind(GetReport::class, GetReportHandler::class);
        $this->app->bind(CalculateSalary::class, CalculateSalaryHandler::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
