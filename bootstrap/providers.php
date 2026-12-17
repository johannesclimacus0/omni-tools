<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\HorizonServiceProvider;
use OmniTools\Modules\Homework\Infrastructure\Providers\HomeworkServiceProvider;
use OmniTools\Modules\Integration\Infrastructure\Providers\IntegrationServiceProvider;
use OmniTools\Modules\Schedule\Infrastructure\Providers\ScheduleServiceProvider;
use OmniTools\Modules\Workload\Infrastructure\Providers\WorkloadServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    HorizonServiceProvider::class,
    IntegrationServiceProvider::class,
    ScheduleServiceProvider::class,
    HomeworkServiceProvider::class,
    WorkloadServiceProvider::class,
];
