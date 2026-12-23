<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\Commands\LinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;

interface LinkOmniAccount
{
    public function execute(LinkOmniAccountCommand $command): OmniAccountDTO;
}
