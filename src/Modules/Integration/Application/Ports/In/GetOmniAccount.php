<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;

interface GetOmniAccount
{
    public function execute(GetOmniAccountQuery $query): OmniAccountDTO;
}
