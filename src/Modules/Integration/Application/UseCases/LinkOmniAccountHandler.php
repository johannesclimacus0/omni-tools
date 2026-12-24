<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\LinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountProfileMismatchException;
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

        return $this->repository->withLockedAccount(
            $command->userId,
            $command->id,
            function (OmniAccountDTO $account) use ($profile): OmniAccountDTO {
                if ($account->externalId !== $profile->externalId) {
                    throw new OmniAccountProfileMismatchException('The Omni profile does not match the linked account.');
                }

                return $this->repository->link($account->userId, $profile);
            },
        );
    }
}
