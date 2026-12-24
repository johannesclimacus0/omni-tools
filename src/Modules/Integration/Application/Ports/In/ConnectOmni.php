<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;

interface ConnectOmni
{
    public function execute(CredentialsDTO $credentials, ?int $userId = null): ConnectionResultDTO;
}
