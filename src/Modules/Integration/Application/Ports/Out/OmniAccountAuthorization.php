<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\Out;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;

interface OmniAccountAuthorization
{
    public function findReference(OmniAccountDTO $account): ?string;

    public function reconnect(OmniAccountDTO $account, CredentialsDTO $credentials): ConnectionResultDTO;

    public function revoke(OmniAccountDTO $account): void;
}
