<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\Commands\UnlinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Ports\In\UnlinkOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;

final readonly class UnlinkOmniAccountHandler implements UnlinkOmniAccount
{
    public function __construct(
        private OmniAccountRepository $repository,
    ) {}

    public function execute(UnlinkOmniAccountCommand $command): void
    {
        if (! $this->repository->unlink(
            $command->userId,
            $command->id,
        )) {
            throw new OmniAccountNotFoundException('Omni account not found.');
        }
    }
}
