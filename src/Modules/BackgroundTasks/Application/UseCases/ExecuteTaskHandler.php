<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\UseCases;

use DateTimeImmutable;
use OmniTools\Modules\BackgroundTasks\Application\Commands\ExecuteTaskCommand;
use OmniTools\Modules\BackgroundTasks\Application\DTO\TaskContextDTO;
use OmniTools\Modules\BackgroundTasks\Application\Exceptions\TaskExecutionException;
use OmniTools\Modules\BackgroundTasks\Application\Ports\In\ExecuteTask;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandlerRegistry;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskRunRepository;

final class ExecuteTaskHandler implements ExecuteTask
{
    public function __construct(
        private TaskHandlerRegistry $registry,
        private TaskRunRepository $repository,
    ) {}

    public function execute(ExecuteTaskCommand $command): void
    {
        $now = new DateTimeImmutable;

        $expiresAt = $now->modify('+120 seconds');
        $run = $this->repository->tryStart($command->runId, $now, $expiresAt);

        if ($run === null) {
            return;
        }

        $handler = $this->registry->find($run->type());

        if ($handler === null) {
            $run->fail(new DateTimeImmutable, 'task_handler_not_found');
            $this->repository->save($run);

            return;
        }

        $context = new TaskContextDTO(
            runId: $command->runId,
            userId: $run->userId(),
            payload: $run->payload(),
            attempt: $run->attempts(),
        );

        try {
            $handler->handle($context);
        } catch (TaskExecutionException $e) {
            $failedAt = new DateTimeImmutable;
            if ($e->retryDelaySeconds !== null && $run->hasAttemptsAvailable()) {
                $run->retry($e->errorCode, $failedAt->modify("+{$e->retryDelaySeconds} seconds"));
            } else {
                $run->fail($failedAt, $e->errorCode);
            }

            $this->repository->save($run);

            return;
        }

        $run->succeed(new DateTimeImmutable);
        $this->repository->save($run);
    }
}
