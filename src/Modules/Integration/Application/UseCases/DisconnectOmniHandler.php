<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;

class DisconnectOmniHandler implements DisconnectOmni
{
    public function __construct(
        private OmniGateway $omniGateway,
    ) {}

    public function execute(string $sessionId): void
    {
        $this->omniGateway->disconnect($sessionId);
    }
}
