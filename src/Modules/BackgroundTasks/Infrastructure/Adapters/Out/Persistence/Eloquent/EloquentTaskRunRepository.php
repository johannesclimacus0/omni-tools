<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Persistence\Eloquent;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;
use LogicException;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskRunRepository;
use OmniTools\Modules\BackgroundTasks\Domain\Entities\TaskRun;
use OmniTools\Modules\BackgroundTasks\Domain\Enums\TaskStatusEnum;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;
use OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\TaskRunModel;
use RuntimeException;
use UnexpectedValueException;

final class EloquentTaskRunRepository implements TaskRunRepository
{
    public function create(TaskRun $run): TaskRun
    {
        if ($run->id() !== null) {
            throw new LogicException('Cannot create a task run that already has an id.');
        }

        $model = new TaskRunModel([
            'user_id' => $run->userId(),
            'type' => $run->type()->value,
            'payload' => $run->payload(),
            'max_attempts' => $run->maxAttempts(),
            'created_at' => $run->createdAt(),
        ]);

        $this->persistState($model, $run);

        return $this->toDomain($model);
    }

    public function findById(int $id): ?TaskRun
    {
        $model = TaskRunModel::query()->find($id);

        return $model === null ? null : $this->toDomain($model);
    }

    public function tryStart(int $id, DateTimeImmutable $now, DateTimeImmutable $attemptExpiresAt): ?TaskRun
    {
        return DB::transaction(function () use ($id, $now, $attemptExpiresAt): ?TaskRun {
            $model = TaskRunModel::query()->lockForUpdate()->find($id);
            if ($model === null) {
                return null;
            }

            $run = $this->toDomain($model);

            if (! $run->canStartAt($now)) {
                return null;
            }

            $run->start($now, $attemptExpiresAt);

            $this->persistState($model, $run);

            return $run;
        });
    }

    public function save(TaskRun $run): void
    {
        if ($run->id() === null) {
            throw new LogicException('Cannot update a task run that does not have an id.');
        }

        DB::transaction(function () use ($run): void {
            $model = TaskRunModel::query()->lockForUpdate()->find($run->id());

            if ($model === null) {
                throw new RuntimeException("Task run {$run->id()} was not found.");
            }

            if ($model->status !== TaskStatusEnum::Running || $model->attempts !== $run->attempts()) {
                throw new RuntimeException("Stale result for run {$run->id()}, attempt {$run->attempts()}.");
            }

            $this->persistState($model, $run);
        });
    }

    private function persistState(TaskRunModel $model, TaskRun $run): void
    {
        $model->fill([
            'status' => $run->status(),
            'attempts' => $run->attempts(),
            'started_at' => $run->startedAt(),
            'attempt_expires_at' => $run->attemptExpiresAt(),
            'next_attempt_at' => $run->nextAttemptAt(),
            'finished_at' => $run->finishedAt(),
            'error_code' => $run->errorCode(),
            'error_message' => $run->errorMessage(),
        ]);

        if (! $model->save()) {
            throw new RuntimeException("Failed to save task run of type {$run->type()->value}.");
        }
    }

    private function toDomain(TaskRunModel $model): TaskRun
    {
        $id = $model->getKey() ?? throw new UnexpectedValueException('Missing task run ID.');

        return new TaskRun(
            id: $id,
            createdAt: $model->created_at,
            type: new TaskTypeVO($model->type),
            userId: $model->user_id,
            payload: $model->payload,
            status: $model->status,
            attempts: $model->attempts,
            maxAttempts: $model->max_attempts,
            startedAt: $model->started_at,
            finishedAt: $model->finished_at,
            attemptExpiresAt: $model->attempt_expires_at,
            nextAttemptAt: $model->next_attempt_at,
            errorCode: $model->error_code,
            errorMessage: $model->error_message,
        );
    }
}
