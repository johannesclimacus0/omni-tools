<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccountSessionReference;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;

final readonly class GetOmniAccountSessionReferenceHandler implements GetOmniAccountSessionReference
{
    public function __construct(
        private GetOmniAccount $getAccount,
        private OmniAccountAuthorization $authorization,
    ) {}

    public function execute(GetOmniAccountQuery $query): ?string
    {
        return $this->authorization->findReference($this->getAccount->execute($query));
    }
}
