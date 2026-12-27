<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniSessionReferenceForSynchronization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;

final readonly class GetOmniSessionReferenceForSynchronizationHandler implements GetOmniSessionReferenceForSynchronization
{
    public function __construct(
        private OmniAccountRepository $repository,
        private OmniAccountAuthorization $authorization,
    ) {}

    public function execute(int $omniAccountId): ?string
    {
       $account = $this->repository->findByIdForSynchronization($omniAccountId)
           ?? throw new OmniAccountNotFoundException('Omni account not found.');

       return $this->authorization->findReference($account);
    }
}
