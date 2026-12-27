<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

interface GetOmniSessionReferenceForSynchronization
{
    public function execute(int $omniAccountId): ?string;
}
