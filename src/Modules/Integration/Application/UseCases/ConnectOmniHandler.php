<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;

final readonly class ConnectOmniHandler implements ConnectOmni
{
    public function __construct(
        private OmniGateway $gateway,
    ) {}

    public function execute(CredentialsDTO $credentials, ?int $userId = null): ConnectionResultDTO
    {
        return $this->gateway->connect($credentials, $userId);
    }
}
