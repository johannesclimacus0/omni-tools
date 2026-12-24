<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\ReconnectOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\ReconnectOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountAuthorization;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;

final readonly class ReconnectOmniAccountHandler implements ReconnectOmniAccount
{
    public function __construct(
        private OmniAccountRepository $accounts,
        private OmniAccountAuthorization $authorization,
    ) {}

    public function execute(ReconnectOmniAccountCommand $command): ConnectionResultDTO
    {
        return $this->accounts->withLockedAccount(
            $command->userId,
            $command->id,
            fn (OmniAccountDTO $account): ConnectionResultDTO => $this->authorization->reconnect($account, $command->credentials),
        );
    }
}
