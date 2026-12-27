<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\UseCases;

use DateTimeImmutable;
use LogicException;
use OmniTools\Modules\BackgroundTasks\Application\Commands\StartTaskCommand;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\StartTask;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskDispatcher;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskRunRepository;
use OmniTools\Modules\BackgroundTasks\Domain\Entities\TaskRun;

final class StartTaskHandler implements StartTask
{
    public function __construct(
        private TaskRunRepository $taskRunRepository,
        private TaskDispatcher $dispatcher,
    ) {}

    public function execute(StartTaskCommand $command): int
    {
        $run = $this->taskRunRepository->create(new TaskRun(
            id: null,
            createdAt: new DateTimeImmutable,
            type: $command->type,
            userId: $command->userId,
            payload: $command->payload,
            maxAttempts: $command->maxAttempts,
        ));

        $id = $run->id() ?? throw new LogicException('Run ID is missing.');

        $this->dispatcher->dispatch($id);

        return $id;
    }
}
