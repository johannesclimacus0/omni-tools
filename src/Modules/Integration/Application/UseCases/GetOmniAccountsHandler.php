<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccounts;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountsQuery;

final readonly class GetOmniAccountsHandler implements GetOmniAccounts
{
    public function __construct(
        private OmniAccountRepository $repository,
    ) {}

    /** @return list<OmniAccountDTO> */
    public function execute(GetOmniAccountsQuery $query): array
    {
        return $this->repository->findAllByUser($query->userId);
    }
}
