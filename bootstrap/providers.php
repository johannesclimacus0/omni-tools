<?php

use App\Providers\AppServiceProvider;
use App\Providers\HorizonServiceProvider;
use OmniTools\Modules\BackgroundTasks\Infrastructure\Providers\BackgroundTasksServiceProvider;
use OmniTools\Modules\Homework\Infrastructure\Providers\HomeworkServiceProvider;
use OmniTools\Modules\Identity\Infrastructure\Providers\IdentityServiceProvider;
use OmniTools\Modules\Integration\Infrastructure\Providers\IntegrationServiceProvider;
use OmniTools\Modules\Schedule\Infrastructure\Providers\ScheduleServiceProvider;
use OmniTools\Modules\Workload\Infrastructure\Providers\WorkloadServiceProvider;

return [
    AppServiceProvider::class,
    IdentityServiceProvider::class,
    HorizonServiceProvider::class,
    IntegrationServiceProvider::class,
    ScheduleServiceProvider::class,
    HomeworkServiceProvider::class,
    WorkloadServiceProvider::class,
    BackgroundTasksServiceProvider::class,
];
