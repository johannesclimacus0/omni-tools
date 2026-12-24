<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\ActivateOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountActivationDTO;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\ActivateOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;

final readonly class ActivateOmniAccountHandler implements ActivateOmniAccount
{
    public function __construct(
        private OmniAccountRepository $accounts,
        private OmniAccountAuthorization $authorization,
    ) {}

    public function execute(ActivateOmniAccountCommand $command): OmniAccountActivationDTO
    {
        return $this->accounts->withLockedAccount(
            $command->userId,
            $command->id,
            fn (OmniAccountDTO $account): OmniAccountActivationDTO => new OmniAccountActivationDTO($account, $this->authorization->findReference($account)),
        );
    }
}
