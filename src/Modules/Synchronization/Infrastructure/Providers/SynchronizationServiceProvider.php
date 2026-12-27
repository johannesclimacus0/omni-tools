<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Synchronization\Application\Ports\In\ExecuteSynchronization;
use OmniTools\Modules\Synchronization\Application\Ports\In\StartSynchronization;
use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationDispatcher;
use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationRunRepository;
use OmniTools\Modules\Synchronization\Application\UseCases\ExecuteSynchronizationHandler;
use OmniTools\Modules\Synchronization\Application\UseCases\StartSynchronizationHandler;
use OmniTools\Modules\Synchronization\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentSynchronizationRunRepository;
use OmniTools\Modules\Synchronization\Infrastructure\Adapters\Out\Queue\LaravelSynchronizationDispatcher;

final class SynchronizationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SynchronizationDispatcher::class, LaravelSynchronizationDispatcher::class);
        $this->app->bind(StartSynchronization::class, StartSynchronizationHandler::class);
        $this->app->bind(SynchronizationRunRepository::class, EloquentSynchronizationRunRepository::class);
        $this->app->bind(ExecuteSynchronization::class, ExecuteSynchronizationHandler::class);
    }
}
