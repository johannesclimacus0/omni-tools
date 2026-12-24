<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;

final readonly class GetOmniAccountHandler implements GetOmniAccount
{
    public function __construct(
        private OmniAccountRepository $repository,
    ) {}

    public function execute(GetOmniAccountQuery $query): OmniAccountDTO
    {
        return $this->repository->findById(
            $query->userId,
            $query->id,
        ) ?? throw new OmniAccountNotFoundException('Omni account not found.');
    }
}
