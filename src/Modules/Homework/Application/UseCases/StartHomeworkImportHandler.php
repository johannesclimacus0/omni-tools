<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\BackgroundTasks\Application\Commands\StartTaskCommand;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\StartTask;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;
use OmniTools\Modules\Homework\Application\Commands\ImportAccountHomeworkCommand;
use OmniTools\Modules\Homework\Application\Ports\In\StartHomeworkImport;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;

final readonly class StartHomeworkImportHandler implements StartHomeworkImport
{
    public function __construct(
        private GetOmniAccount $getAccount,
        private StartTask $startTask,
    ) {}

    public function execute(ImportAccountHomeworkCommand $command): int
    {
        $account = $this->getAccount->execute(new GetOmniAccountQuery($command->userId, $command->omniAccountId));

        return $this->startTask->execute(new StartTaskCommand(
            type: new TaskTypeVO(ImportAccountHomeworkCommand::TASK_TYPE),
            userId: $account->userId,
            payload: [
                'omni_account_id' => $account->id,
                'group_id' => $command->parameters->groupId,
                'subject_id' => $command->parameters->subjectId,
                'limit' => $command->parameters->limit,
                'offset' => $command->parameters->offset,
            ],
        ));
    }
}
