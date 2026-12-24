<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\Commands\UnlinkOmniAccountCommand;

interface UnlinkOmniAccount
{
    public function execute(UnlinkOmniAccountCommand $command): void;
}
