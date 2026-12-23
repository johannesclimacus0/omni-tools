<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\LinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Application\Ports\In\LinkOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class LinkOmniAccountHandler implements LinkOmniAccount
{
    public function __construct(
        private GetOmniProfile $getOmniProfile,
        private OmniAccountRepository $repository,
    ) {}

    public function execute(LinkOmniAccountCommand $command): OmniAccountDTO
    {
        $profile = $this->getOmniProfile->execute($command->sessionId);

        if ($profile->externalId <= 0) {
            throw new InvalidQueryException('Invalid external account identifier.');
        }

        return $this->repository->link(
            $command->userId,
            $profile,
        );
    }
}
