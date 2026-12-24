<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Schedule\Application\Ports\In\GetSchedule;
use OmniTools\Modules\Schedule\Application\Ports\In\ImportSchedule;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleRepository;
use OmniTools\Modules\Schedule\Application\UseCases\GetScheduleHandler;
use OmniTools\Modules\Schedule\Application\UseCases\ImportScheduleHandler;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\OmniScheduleGatewayAdapter;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Persistence\Postgres\PostgresScheduleRepository;

final class ScheduleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ScheduleGateway::class, OmniScheduleGatewayAdapter::class);
        $this->app->bind(GetSchedule::class, GetScheduleHandler::class);
        $this->app->bind(ImportSchedule::class, ImportScheduleHandler::class);
        $this->app->bind(ScheduleRepository::class, PostgresScheduleRepository::class);
    }
}
