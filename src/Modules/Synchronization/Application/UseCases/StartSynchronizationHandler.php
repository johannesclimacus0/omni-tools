<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\UseCases;

use DateTimeImmutable;
use LogicException;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;
use OmniTools\Modules\Synchronization\Application\Commands\StartSynchronizationCommand;
use OmniTools\Modules\Synchronization\Application\Ports\In\StartSynchronization;
use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationDispatcher;
use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationRunRepository;
use OmniTools\Modules\Synchronization\Domain\Entities\SynchronizationRun;

final readonly class StartSynchronizationHandler implements StartSynchronization
{
    public function __construct(
        private GetOmniAccount $getOmniAccount,
        private SynchronizationRunRepository $repository,
        private SynchronizationDispatcher $dispatcher,
    ) {}

    public function execute(StartSynchronizationCommand $command): int {
        $account = $this->getOmniAccount->execute(
            new GetOmniAccountQuery(
                userId: $command->userId,
                id: $command->omniAccountId,
            ),
        );

        $run = new SynchronizationRun(
            id: null,
            omniAccountId: $account->id,
            type: $command->type,
            trigger: $command->trigger,
            createdAt: new DateTimeImmutable(),
            parameters: $command->parameters,
        );

        $run = $this->repository->create($run);

        $id = $run->id() ?? throw new LogicException('Run ID is missing.');

        $this->dispatcher->dispatch($id);

        return $id;
    }
}
