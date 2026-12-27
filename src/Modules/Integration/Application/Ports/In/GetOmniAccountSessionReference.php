<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;

interface GetOmniAccountSessionReference
{
    public function execute(GetOmniAccountQuery $query): ?string;
}
