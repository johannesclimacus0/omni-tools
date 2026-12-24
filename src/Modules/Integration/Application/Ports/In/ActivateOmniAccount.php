<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\Commands\ActivateOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountActivationDTO;

interface ActivateOmniAccount
{
    public function execute(ActivateOmniAccountCommand $command): OmniAccountActivationDTO;
}
