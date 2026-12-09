<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResult;
use OmniTools\Modules\Integration\Application\DTO\Credentials;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;

class ConnectOmniHandler implements ConnectOmni
{
    public function __construct(
        private OmniGateway $gateway,
    ) {}

    public function execute(Credentials $credentials): ConnectionResult
    {
        return $this->gateway->connect($credentials);
    }
}
