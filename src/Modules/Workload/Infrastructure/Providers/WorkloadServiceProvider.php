<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\UseCases\CalculateSalaryHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetReportHandler;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\OmniReportGatewayAdapter;

final class WorkloadServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReportGateway::class, OmniReportGatewayAdapter::class);
        $this->app->bind(GetReport::class, GetReportHandler::class);
        $this->app->bind(CalculateSalary::class, CalculateSalaryHandler::class);
    }
}
