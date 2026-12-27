<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\ActivateOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccounts;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniSessionReferenceForSynchronization;
use OmniTools\Modules\Integration\Application\Ports\In\ReconnectOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\In\UnlinkOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;
use OmniTools\Modules\Integration\Application\UseCases\ActivateOmniAccountHandler;
use OmniTools\Modules\Integration\Application\UseCases\ConnectOmniHandler;
use OmniTools\Modules\Integration\Application\UseCases\DisconnectOmniAccountHandler;
use OmniTools\Modules\Integration\Application\UseCases\DisconnectOmniHandler;
use OmniTools\Modules\Integration\Application\UseCases\GetOmniAccountHandler;
use OmniTools\Modules\Integration\Application\UseCases\GetOmniAccountsHandler;
use OmniTools\Modules\Integration\Application\UseCases\GetOmniProfileHandler;
use OmniTools\Modules\Integration\Application\UseCases\GetOmniSessionReferenceForSynchronizationHandler;
use OmniTools\Modules\Integration\Application\UseCases\ReconnectOmniAccountHandler;
use OmniTools\Modules\Integration\Application\UseCases\UnlinkOmniAccountHandler;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\OmniGatewayAdapter;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentOmniAccountOwnership;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentOmniAccountRepository;
use OmniTools\Modules\Integration\Infrastructure\Authorization\Policies\OmniAccountPolicy;
use OmniTools\Modules\Integration\Infrastructure\Listeners\DisconnectOmniOnAuthChanged;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniAccountOwnership;

final class IntegrationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OmniAccountOwnership::class, EloquentOmniAccountOwnership::class);
        $this->app->bind(ActivateOmniAccount::class, ActivateOmniAccountHandler::class);
        $this->app->bind(ReconnectOmniAccount::class, ReconnectOmniAccountHandler::class);
        $this->app->bind(DisconnectOmniAccount::class, DisconnectOmniAccountHandler::class);
        $this->app->bind(OmniAccountAuthorization::class, OmniGatewayAdapter::class);
        $this->app->bind(OmniGateway::class, OmniGatewayAdapter::class);
        $this->app->bind(ConnectOmni::class, ConnectOmniHandler::class);
        $this->app->bind(GetOmniProfile::class, GetOmniProfileHandler::class);
        $this->app->bind(DisconnectOmni::class, DisconnectOmniHandler::class);
        $this->app->bind(OmniAccountRepository::class, EloquentOmniAccountRepository::class);
        $this->app->bind(GetOmniAccounts::class, GetOmniAccountsHandler::class);
        $this->app->bind(GetOmniAccount::class, GetOmniAccountHandler::class);
        $this->app->bind(UnlinkOmniAccount::class, UnlinkOmniAccountHandler::class);
        $this->app->bind(GetOmniSessionReferenceForSynchronization::class, GetOmniSessionReferenceForSynchronizationHandler::class);
    }

    public function boot(): void
    {
        Gate::policy(OmniAccountDTO::class, OmniAccountPolicy::class);

        Event::listen(Login::class, DisconnectOmniOnAuthChanged::class);

        Event::listen(Logout::class, DisconnectOmniOnAuthChanged::class);
    }
}
