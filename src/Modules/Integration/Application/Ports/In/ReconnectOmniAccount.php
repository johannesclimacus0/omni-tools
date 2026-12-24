<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\Commands\ReconnectOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;

interface ReconnectOmniAccount
{
    public function execute(ReconnectOmniAccountCommand $command): ConnectionResultDTO;
}
