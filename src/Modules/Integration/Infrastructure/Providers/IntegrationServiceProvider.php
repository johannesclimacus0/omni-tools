<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;
use OmniTools\Modules\Integration\Application\UseCases\ConnectOmniHandler;
use OmniTools\Modules\Integration\Application\UseCases\DisconnectOmniHandler;
use OmniTools\Modules\Integration\Application\UseCases\GetOmniProfileHandler;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\OmniGatewayAdapter;

final class IntegrationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OmniGateway::class, OmniGatewayAdapter::class);
        $this->app->bind(ConnectOmni::class, ConnectOmniHandler::class);
        $this->app->bind(GetOmniProfile::class, GetOmniProfileHandler::class);
        $this->app->bind(DisconnectOmni::class, DisconnectOmniHandler::class);
    }
}
