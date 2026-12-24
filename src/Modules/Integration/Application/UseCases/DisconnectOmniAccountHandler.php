<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\DisconnectOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;

final readonly class DisconnectOmniAccountHandler implements DisconnectOmniAccount
{
    public function __construct(
        private OmniAccountRepository $accounts,
        private OmniAccountAuthorization $authorization,
    ) {}

    public function execute(DisconnectOmniAccountCommand $command): void
    {
        $this->accounts->withLockedAccount(
            $command->userId,
            $command->id,
            fn (OmniAccountDTO $account) => $this->authorization->revoke($account),
        );
    }
}
