<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountsQuery;

interface GetOmniAccounts
{
    /** @return list<OmniAccountDTO> */
    public function execute(GetOmniAccountsQuery $query): array;
}
