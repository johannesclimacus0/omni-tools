<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\UseCases;

use OmniTools\Modules\BackgroundTasks\Application\Commands\StartTaskCommand;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\StartTask;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;
use OmniTools\Modules\Schedule\Application\Commands\ImportAccountScheduleCommand;
use OmniTools\Modules\Schedule\Application\Ports\In\StartScheduleImport;

final readonly class StartScheduleImportHandler implements StartScheduleImport
{
    public function __construct(
        private GetOmniAccount $getAccount,
        private StartTask $startTask,
    ) {}

    public function execute(ImportAccountScheduleCommand $command): int
    {
        $account = $this->getAccount->execute(new GetOmniAccountQuery($command->userId, $command->omniAccountId));

        return $this->startTask->execute(new StartTaskCommand(
            type: new TaskTypeVO(ImportAccountScheduleCommand::TASK_TYPE),
            userId: $account->userId,
            payload: [
                'omni_account_id' => $account->id,
                'from' => $command->parameters->from->format('Y-m-d'),
                'to' => $command->parameters->to->format('Y-m-d'),
            ],
        ));
    }
}
