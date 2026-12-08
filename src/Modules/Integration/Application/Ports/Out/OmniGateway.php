<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\Out;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResult;
use OmniTools\Modules\Integration\Application\DTO\Credentials;

interface OmniGateway
{
    public function connect(Credentials $credentials): ConnectionResult;
}
