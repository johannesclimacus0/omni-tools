<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\UnlinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Ports\In\UnlinkOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;

final readonly class UnlinkOmniAccountHandler implements UnlinkOmniAccount
{
    public function __construct(
        private OmniAccountRepository $repository,
        private OmniAccountAuthorization $authorization,
    ) {}

    public function execute(UnlinkOmniAccountCommand $command): void
    {
        $this->repository->withLockedOwner($command->userId, function () use ($command): void {
            $this->repository->withLockedAccount(
                $command->userId,
                $command->id,
                function (OmniAccountDTO $account): void {
                    $this->authorization->revoke($account);

                    if (! $this->repository->unlink($account->userId, $account->id)) {
                        throw new OmniAccountNotFoundException('Omni account not found.');
                    }
                },
            );
        });
    }
}
