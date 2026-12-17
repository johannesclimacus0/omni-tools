<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Schedule\Application\Ports\In\GetSchedule;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\UseCases\GetScheduleHandler;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\OmniScheduleGatewayAdapter;

final class ScheduleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ScheduleGateway::class, OmniScheduleGatewayAdapter::class);
        $this->app->bind(GetSchedule::class, GetScheduleHandler::class);
    }
}
