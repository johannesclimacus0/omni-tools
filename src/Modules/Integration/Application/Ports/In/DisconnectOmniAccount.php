<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\Commands\DisconnectOmniAccountCommand;

interface DisconnectOmniAccount
{
    public function execute(DisconnectOmniAccountCommand $command): void;
}
