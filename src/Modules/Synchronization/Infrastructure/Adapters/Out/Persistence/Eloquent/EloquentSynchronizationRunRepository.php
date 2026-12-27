<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Infrastructure\Adapters\Out\Persistence\Eloquent;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;
use LogicException;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationStatusEnum;
use RuntimeException;
use OmniTools\Modules\Synchronization\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\SynchronizationRunModel;
use UnexpectedValueException;
use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationRunRepository;
use OmniTools\Modules\Synchronization\Domain\Entities\SynchronizationRun;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTypeEnum;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\HomeworkParametersVO;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\ScheduleParametersVO;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\WorkloadParametersVO;

class EloquentSynchronizationRunRepository implements SynchronizationRunRepository
{
    private const string DATE_FORMAT = 'Y-m-d\TH:i:s.uP';

    public function tryStart(int $id, DateTimeImmutable $now, DateTimeImmutable $attemptExpiresAt): ?SynchronizationRun
    {
        return DB::transaction(function () use ($id, $now, $attemptExpiresAt): ?SynchronizationRun {
            $model = SynchronizationRunModel::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->first();

            if ($model === null) {
                return null;
            }

            $entity = $this->toDomain($model);

            if (! $entity->canStartAt($now)) {
                return null;
            }

            $entity->start($now, $attemptExpiresAt);

            $this->persistState($model, $entity);

            return $entity;
        });
    }

    public function create(SynchronizationRun $run): SynchronizationRun
    {
        if ($run->id() !== null) {
            throw new LogicException('Cannot create a synchronization run that already has an id.');
        }

        $model = new SynchronizationRunModel([
            'omni_account_id' => $run->omniAccountId(),
            'type' => $run->type(),
            'trigger' => $run->trigger(),
            'created_at' => $run->createdAt(),
            'max_attempts' => $run->maxAttempts(),
            'parameters' => $this->serializeParameters($run),
        ]);

        $this->persistState($model, $run);

        return $this->toDomain($model);
    }

    public function findById(int $id): ?SynchronizationRun
    {
        $model = SynchronizationRunModel::query()->whereKey($id)->first();

        return $model ? $this->toDomain($model) : null;
    }

    public function save(SynchronizationRun $run): void
    {
        if ($run->id() === null) {
            throw new LogicException('Cannot update a synchronization run that does not have an id.');
        }

        DB::transaction(function () use ($run): void {
            $model = SynchronizationRunModel::query()
                ->whereKey($run->id())
                ->lockForUpdate()
                ->first();

            if ($model === null) {
                throw new RuntimeException("Synchronization run {$run->id()} was not found.");
            }

            if ($model->status !== SynchronizationStatusEnum::Running || $model->attempts !== $run->attempts()) {
                throw new RuntimeException("Stale result for run {$run->id()}, attempt {$run->attempts()}.");
            }

            $this->persistState($model, $run);
        });
    }

    public function recoverExpiredAttempt(int $id, DateTimeImmutable $now): bool
    {
        return DB::transaction(function () use ($id, $now): bool {
            $model = SynchronizationRunModel::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->first();

            if ($model === null) {
                return false;
            }

            $entity = $this->toDomain($model);

            if (! $entity->recoverExpiredAttempt($now)) {
                return false;
            }

            $this->persistState($model, $entity);

            return true;
        });
    }

    private function serializeParameters(SynchronizationRun $run): ?array
    {
        $parameters = $run->parameters();

        return match (true) {
            $parameters instanceof ScheduleParametersVO => [
                'from' => $parameters->from->format(self::DATE_FORMAT),
                'to' => $parameters->to->format(self::DATE_FORMAT),
            ],
            $parameters instanceof WorkloadParametersVO => [
                'month' => $parameters->month,
                'year' => $parameters->year,
            ],
            $parameters instanceof HomeworkParametersVO => [
                'groupId' => $parameters->groupId,
                'subjectId' => $parameters->subjectId,
                'limit' => $parameters->limit,
                'offset' => $parameters->offset,
            ],
            $parameters === null => null,
        };
    }

    private function restoreParameters(
        SynchronizationTypeEnum $type,
        ?array $parameters,
    ): ScheduleParametersVO|WorkloadParametersVO|HomeworkParametersVO|null {
        $integer = static function (string $key) use ($parameters): int {
            $value = $parameters[$key] ?? null;
            if (! is_int($value)) {
                throw new UnexpectedValueException("Expected integer parameter: $key.");
            }

            return $value;
        };

        $date = static function (string $key) use ($parameters): DateTimeImmutable {
            $value = $parameters[$key] ?? null;
            if (! is_string($value) || str_contains($value, "\0")) {
                throw new UnexpectedValueException("Expected date parameter: $key.");
            }

            $parsed = DateTimeImmutable::createFromFormat(self::DATE_FORMAT, $value);
            if ($parsed === false || $parsed->format(self::DATE_FORMAT) !== $value) {
                throw new UnexpectedValueException("Invalid date parameter: $key.");
            }

            return $parsed;
        };

        return match ($type) {
            SynchronizationTypeEnum::Schedule => new ScheduleParametersVO($date('from'), $date('to')),
            SynchronizationTypeEnum::Workload => new WorkloadParametersVO($integer('month'), $integer('year')),
            SynchronizationTypeEnum::Homework => new HomeworkParametersVO(
                $integer('groupId'),
                $integer('subjectId'),
                $integer('limit'),
                $integer('offset'),
            ),
            SynchronizationTypeEnum::NewHomeworks => $parameters === null
                ? null
                : throw new UnexpectedValueException('New homeworks synchronization requires null parameters.'),
        };
    }

    private function toDomain(SynchronizationRunModel $model): SynchronizationRun
    {
        $id = $model->getKey() ?? throw new UnexpectedValueException('Missing synchronization run ID.');

        return new SynchronizationRun(
            id: $id,
            omniAccountId: $model->omni_account_id,
            type: $model->type,
            trigger: $model->trigger,
            createdAt: $model->created_at,
            status: $model->status,
            attempts: $model->attempts,
            maxAttempts: $model->max_attempts,
            startedAt: $model->started_at,
            finishedAt: $model->finished_at,
            errorCode: $model->error_code,
            errorMessage: $model->error_message,
            attemptExpiresAt: $model->attempt_expires_at,
            nextAttemptAt: $model->next_attempt_at,
            parameters: $this->restoreParameters($model->type, $model->parameters),
        );
    }

    private function persistState(SynchronizationRunModel $model, SynchronizationRun $entity): void
    {
        $model->fill([
            'status' => $entity->status(),
            'attempts' => $entity->attempts(),
            'started_at' => $entity->startedAt(),
            'attempt_expires_at' => $entity->attemptExpiresAt(),
            'next_attempt_at' => $entity->nextAttemptAt(),
            'finished_at' => $entity->finishedAt(),
            'error_code' => $entity->errorCode(),
            'error_message' => $entity->errorMessage(),
        ]);

        if (! $model->save()) {
            throw new RuntimeException("Failed to update synchronization run {$entity->id()}.");
        }
    }
}
