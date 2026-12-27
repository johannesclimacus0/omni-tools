<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\ExecuteTask;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\StartTask;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskDispatcher;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandler;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandlerRegistry;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskRunRepository;
use OmniTools\Modules\BackgroundTasks\Application\UseCases\ExecuteTaskHandler;
use OmniTools\Modules\BackgroundTasks\Application\UseCases\StartTaskHandler;
use OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentTaskRunRepository;
use OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Queue\LaravelTaskDispatcher;
use OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Registry\LaravelTaskHandlerRegistry;

final class BackgroundTasksServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ExecuteTask::class, ExecuteTaskHandler::class);
        $this->app->bind(StartTask::class, StartTaskHandler::class);
        $this->app->bind(TaskDispatcher::class, LaravelTaskDispatcher::class);
        $this->app->bind(TaskRunRepository::class, EloquentTaskRunRepository::class);
        $this->app->bind(TaskHandlerRegistry::class, static fn ($app) => new LaravelTaskHandlerRegistry(
            $app->tagged(TaskHandler::class),
        ));
    }
}
